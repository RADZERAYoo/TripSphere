document.addEventListener("DOMContentLoaded", async function () {

    const map = L.map("travelMap", {
        center: [20, 0],
        zoom: 2,
        minZoom: 2,
        maxZoom: 18,
        worldCopyJump: true
    });

   

L.tileLayer("https://tiles.stadiamaps.com/tiles/alidade_smooth_dark/{z}/{x}/{y}{r}.png", {
    attribution: '&copy; <a href="https://stadiamaps.com/">Stadia Maps</a> &copy; <a href="https://openmaptiles.org/">OpenMapTiles</a> &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    maxZoom: 20
}).addTo(map);


    map.setMaxBounds([[-85, -180], [85, 180]]);

   const destinationList = document.getElementById("destinationList");
const searchInput = document.getElementById("destinationSearch");
const filterButtons = document.querySelectorAll("[data-filter]");

console.log("Map elements:", {
    destinationList,
    searchInput,
    filterButtons
});

    let allTrips = [];
    let markers = [];

    const statusColors = {
        planned: "#20d9ff",
        ongoing: "#895bff",
        completed: "#42f5c5"
    };

    function escapeHTML(value) {
        return String(value ?? "").replace(/[&<>"']/g, function (char) {
            return {
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#039;"
            }[char];
        });
    }

    


function createMarker(trip) {

    const lat = parseFloat(trip.latitude);
    const lng = parseFloat(trip.longitude);

    const status = (trip.status || "planned").toLowerCase();

    const markerColors = {
        planned: "#20d9ff",
        ongoing: "#895bff",
        completed: "#42f5c5"
    };

    const markerColor = markerColors[status] || "#20d9ff";

    const customIcon = L.divIcon({
        className: "custom-destination-marker",
        html: `
            <div class="marker-wrapper"
                 style="--marker-color: ${markerColor}">

                <div class="marker-pulse"></div>

                <div class="marker-core">
                    <span>✦</span>
                </div>

            </div>
        `,
        iconSize: [44, 44],
        iconAnchor: [22, 22],
        popupAnchor: [0, -22]
    });

    const marker = L.marker([lat, lng], {
        icon: customIcon
    });

    marker.bindPopup(`
        <div class="map-popup-content">
            <h3>${escapeHTML(trip.destination_name)}</h3>
            <p>${escapeHTML(trip.destination_country)}</p>
            <span>${escapeHTML(status)}</span>
        </div>
    `);

    return marker;
}




    function renderTrips() {
        const searchTerm = searchInput.value.trim().toLowerCase();

        const activeFilter = document.querySelector(
            "[data-filter].active"
        )?.dataset.filter || "all";

        markers.forEach(marker => map.removeLayer(marker));
        markers = [];

        const filteredTrips = allTrips.filter(trip => {
            const matchesSearch =
                String(trip.destination_name).toLowerCase().includes(searchTerm) ||
                String(trip.destination_country).toLowerCase().includes(searchTerm);

            const matchesStatus =
                activeFilter === "all" ||
                String(trip.status).toLowerCase() === activeFilter;

            return matchesSearch && matchesStatus;
        });

        destinationList.innerHTML = "";

        if (filteredTrips.length === 0) {
            destinationList.innerHTML =
                '<p class="map-empty-state">No destinations found.</p>';
        }

        filteredTrips.forEach(trip => {
            const marker = createMarker(trip);
            marker.addTo(map); // ADD THIS LINE
            markers.push(marker);

            const status = String(trip.status || "planned").toLowerCase();

            const card = document.createElement("div");
            card.className = "destination-map-card";

            card.innerHTML = `
                <div class="map-card-info">
                    <h3>${escapeHTML(trip.destination_name)}</h3>
                    <p>${escapeHTML(trip.destination_country)}</p>
                    <span class="map-status ${escapeHTML(status)}">
                        ${escapeHTML(status)}
                    </span>
                </div>
                <span class="map-card-arrow">↗</span>
            `;

            card.addEventListener("click", function () {
                map.flyTo(
                    [Number(trip.latitude), Number(trip.longitude)],
                    6,
                    { duration: 1.5 }
                );

                marker.openPopup();
            });

            destinationList.appendChild(card);
        });

        document.getElementById("totalDestinations").textContent =
            new Set(filteredTrips.map(t => t.destination_id)).size;

        document.getElementById("destinationCount").textContent =
        filteredTrips.length;

        document.getElementById("plannedTrips").textContent =
            filteredTrips.filter(t => t.status === "planned").length;

        document.getElementById("completedTrips").textContent =
            filteredTrips.filter(t => t.status === "completed").length;
    }

    try {
        const response = await fetch("../api/get_map_trips.php");
        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message || "Unable to load map data.");
        }

        allTrips = data.trips || [];

        renderTrips();

        if (markers.length > 0) {
            const group = L.featureGroup(markers);
            map.fitBounds(group.getBounds().pad(0.3), {
                maxZoom: 5
            });
        }

    } catch (error) {
        console.error("Travel Map Error:", error);

        destinationList.innerHTML =
            '<p class="map-empty-state">Unable to load destinations. Please refresh.</p>';
    }

    searchInput.addEventListener("input", renderTrips);

    filterButtons.forEach(button => {
        button.addEventListener("click", function () {
            filterButtons.forEach(btn => btn.classList.remove("active"));
            this.classList.add("active");
            renderTrips();
        });
    });

});