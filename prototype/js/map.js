const libraryLocation = [37.945831, 23.648614]; //συντεταγμένες βιβλιοθήκης

const map =L.map('map').setView(libraryLocation, 17);// το 17 είναι το πόσο zoom έχουμε κάνει στον χάρτι

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; openStreetMap Contributors'
}).addTo(map);
//τοποθέτηση πινέζας στον χάρτι και το όνομα που θα φαίνεται
L.marker(libraryLocation).addTo(map).bindPopup('<b>ΔΗΜΟΤΙΚΗ ΒΙΒΛΙΟΘΗΚΗ ΠΕΙΡΑΙΑ</b><br> Ε. Βενιζέλου &amp; Κολοκοτρώνη, Πειραιάς').openPopup();