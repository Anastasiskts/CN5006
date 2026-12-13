const libraryLocation = [37.9435, 23.6460]; 

const map =L.map('map').setView(libraryLocation, 17);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; openStreetMap Contributors'
}).addTo(map);

L.marker(libraryLocation).addTo(map).bindPopup('<b>ΔΗΜΟΤΙΚΗ ΒΙΒΛΙΟΘΗΚΗ ΠΕΙΡΑΙΑ</b><br> Κολωκοτρώνη 110, Πειραιάς').openPopup();