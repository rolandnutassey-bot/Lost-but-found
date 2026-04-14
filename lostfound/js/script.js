document.addEventListener("DOMContentLoaded", function () {

  // SCROLL ANIMATION
  const faders = document.querySelectorAll(".fade-in");

  window.addEventListener("scroll", () => {
    faders.forEach(section => {
      const position = section.getBoundingClientRect().top;
      const screenPosition = window.innerHeight / 1.3;

      if (position < screenPosition) {
        section.classList.add("show");
      }
    });
  });


  // ADVANCED SEARCH
  const searchInput = document.getElementById("searchInput");
  const cards = document.querySelectorAll(".card");

  if (searchInput) {
    searchInput.addEventListener("keyup", function () {
      let value = searchInput.value.toLowerCase();

      cards.forEach(card => {
        let name = card.dataset.name ? card.dataset.name.toLowerCase() : "";
        let location = card.dataset.location ? card.dataset.location.toLowerCase() : "";

        card.style.display =
          name.includes(value) || location.includes(value) ? "block" : "none";
      });
    });
  }


  // FILTER ITEMS
  window.filterItems = function (category) {
    cards.forEach(card => {
      let name = card.dataset.name ? card.dataset.name.toLowerCase() : "";

      if (category === "all") {
        card.style.display = "block";
      } else if (name.includes(category.toLowerCase())) {
        card.style.display = "block";
      } else {
        card.style.display = "none";
      }
    });
  };


  // MAP INIT
  var map = L.map("map").setView([5.6037, -0.1870], 12);

  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: "© OpenStreetMap"
  }).addTo(map);


  // MARKER CLUSTERS
  var markers = L.markerClusterGroup();


  // ITEMS ARRAY
  const items = [
    { name: "iPhone 12", type: "lost", location: "Accra Mall", coords: [5.6111, -0.1730] },
    { name: "Brown Wallet", type: "found", location: "Kotoka Airport", coords: [5.6052, -0.1668] },
    { name: "Car Keys", type: "found", location: "Circle Bus Station", coords: [5.5600, -0.2050] }
  ];


  // ADD EXISTING MARKERS
  items.forEach(item => {

    let iconColor = item.type === "lost" ? "red" : "green";

    let markerIcon = L.icon({
      iconUrl: `https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-${iconColor}.png`,
      shadowUrl: "https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png",
      iconSize: [25, 41],
      iconAnchor: [12, 41],
      popupAnchor: [1, -34],
      shadowSize: [41, 41]
    });

    let marker = L.marker(item.coords, { icon: markerIcon })
      .bindPopup(`
        <b>${item.name}</b><br>
        ${item.type.toUpperCase()}<br>
        ${item.location}<br>
        <a href="https://www.google.com/maps/dir/?api=1&destination=${item.coords[0]},${item.coords[1]}" target="_blank">
        Get Directions</a>
      `);

    markers.addLayer(marker);
  });

  map.addLayer(markers);


  // AUTO LOCATE USER
  map.locate({ setView: true, maxZoom: 16 });

  map.on("locationfound", function (e) {
    L.circle(e.latlng, {
      radius: e.accuracy / 2,
      color: "blue",
      fillColor: "blue",
      fillOpacity: 0.3
    })
      .addTo(map)
      .bindPopup("You are here")
      .openPopup();
  });


  // PIN LOCATION
  let selectedMarker;

  map.on("click", function (e) {

    const lat = e.latlng.lat;
    const lng = e.latlng.lng;

    document.getElementById("lat").value = lat;
    document.getElementById("lng").value = lng;

    if (selectedMarker) {
      map.removeLayer(selectedMarker);
    }

    selectedMarker = L.marker([lat, lng])
      .addTo(map)
      .bindPopup("Selected Location")
      .openPopup();
  });


  // DISTANCE CALCULATION (Haversine)
  function calculateDistance(lat1, lng1, lat2, lng2) {

    const R = 6371;

    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLng = (lng2 - lng1) * Math.PI / 180;

    const a =
      Math.sin(dLat / 2) * Math.sin(dLat / 2) +
      Math.cos(lat1 * Math.PI / 180) *
      Math.cos(lat2 * Math.PI / 180) *
      Math.sin(dLng / 2) *
      Math.sin(dLng / 2);

    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

    return R * c;
  }


  // CHECK FOR MATCHES
  function checkForMatches(newItem, itemsList, radiusKm = 5) {

    let matches = [];

    itemsList.forEach(item => {

      if (
        item.type !== newItem.type &&
        item.name.toLowerCase() === newItem.name.toLowerCase()
      ) {

        const distance = calculateDistance(
          newItem.coords[0],
          newItem.coords[1],
          item.coords[0],
          item.coords[1]
        );

        if (distance <= radiusKm) {
          matches.push(item);
        }
      }
    });

    return matches;
  }


  // FORM SUBMISSION
  const form = document.getElementById("reportForm");

  if (form) {

    form.addEventListener("submit", function (e) {

      e.preventDefault();

      const name = document.querySelector('input[placeholder="Item Name"]').value;

      const type = document
        .getElementById("category")
        .value
        .toLowerCase();

      const lat = parseFloat(document.getElementById("lat").value);
      const lng = parseFloat(document.getElementById("lng").value);

      if (!lat || !lng) {
        alert("Please select a location on the map");
        return;
      }

      const newItem = {
        name: name,
        type: type,
        coords: [lat, lng],
        location: "Reported location"
      };


      // MATCH ALERT
      const matches = checkForMatches(newItem, items);

      if (matches.length > 0) {

        let matchNames = matches
          .map(m => `${m.name} at ${m.location}`)
          .join("\n");

        alert(`Possible match found!\n${matchNames}`);
      }


      // ADD MARKER
      items.push(newItem);

      let iconColor = type === "lost" ? "red" : "green";

      let markerIcon = L.icon({
        iconUrl: `https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-${iconColor}.png`,
        shadowUrl: "https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png",
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
      });

      let newMarker = L.marker([lat, lng], { icon: markerIcon })
        .bindPopup(`<b>${name}</b><br>${type.toUpperCase()}`);

      markers.addLayer(newMarker);

      alert("Item reported and added to map!");
    });

  }

});