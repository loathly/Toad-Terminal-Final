function generateToad() {

    const species = [
        "American Toad",
        "Cane Toad",
        "Fire-Bellied Toad",
        "Spadefoot Toad",
        "Oak Toad"
    ];

    const colors = [
        "green",
        "brown",
        "golden",
        "spotted",
        "dark mossy"
    ];

    const images = [
        "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSTU_0YKJ2HRM8acKkscsT-DemQ65z_orW_nw&s",
        "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQtq3ntg8nxFMvxnvLtVf-YBj52qE7Fx9ZqaA&s",
        "https://www.birdsandblooms.com/wp-content/uploads/2015/04/RNussbaumerCATO_027406.jpg",
        "https://www.honoluluzoo.org/wp-content/uploads/Cane-Toad-1276x718.jpg",
        "https://static.wikia.nocookie.net/supermariobrosfilm/images/0/0c/Toadgeneral.png/revision/latest?cb=20230824185308"
    ];

    // Random selection
    let randomSpecies = species[Math.floor(Math.random() * species.length)];
    let randomColor = colors[Math.floor(Math.random() * colors.length)];
    let randomImage = images[Math.floor(Math.random() * images.length)];

    // Update text
    document.getElementById("bubble").innerHTML =
        "You got a <b>" + randomColor + " " + randomSpecies + "</b>!";

    // Update image
    document.getElementById("toadImage").src = randomImage;
}