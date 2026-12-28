const galleryImage = document.getElementById("gallery-image");
let currentImage = 0;

const superiorGalleryImage = document.getElementById("superior-gallery-image");
let currentSuperiorImage = 0;

const honeymoonGalleryImage = document.getElementById(
  "honeymoon-gallery-image",
);
let currentHoneymoonImage = 0;

function openGallery() {
  galleryImage.src = standardImages[currentImage];

  document.getElementById("gallery-lightbox").style.display = "flex";
}

function closeGallery() {
  document.getElementById("gallery-lightbox").style.display = "none";
}

function openSuperiorGallery() {
  superiorGalleryImage.src = superiorImages[currentSuperiorImage];

  document.getElementById("superior-lightbox").style.display = "flex";
}

function closeSuperiorGallery() {
  document.getElementById("superior-lightbox").style.display = "none";
}

function openHoneymoonGallery() {
  honeymoonGalleryImage.src = honeymoonImages[currentHoneymoonImage];

  document.getElementById("honeymoon-lightbox").style.display = "flex";
}

function closeHoneymoonGallery() {
  document.getElementById("honeymoon-lightbox").style.display = "none";
}

function nextImage() {
  currentImage++;

  if (currentImage >= standardImages.length) {
    currentImage = 0;
  }

  galleryImage.src = standardImages[currentImage];
}

function previousImage() {
  currentImage--;

  if (currentImage < 0) {
    currentImage = standardImages.length - 1;
  }
  galleryImage.src = standardImages[currentImage];
}

function nextSuperiorImage() {
  currentSuperiorImage++;

  if (currentSuperiorImage >= superiorImages.length) {
    currentSuperiorImage = 0;
  }

  superiorGalleryImage.src = superiorImages[currentSuperiorImage];
}

function previousSuperiorImage() {
  currentSuperiorImage--;

  if (currentSuperiorImage < 0) {
    currentSuperiorImage = superiorImages.length - 1;
  }

  superiorGalleryImage.src = superiorImages[currentSuperiorImage];
}

function nextHoneymoonImage() {
  currentHoneymoonImage++;

  if (currentHoneymoonImage >= honeymoonImages.length) {
    currentHoneymoonImage = 0;
  }

  honeymoonGalleryImage.src = honeymoonImages[currentHoneymoonImage];
}

function previousHoneymoonImage() {
  currentHoneymoonImage--;

  if (currentHoneymoonImage < 0) {
    currentHoneymoonImage = honeymoonImages.length - 1;
  }

  honeymoonGalleryImage.src = honeymoonImages[currentHoneymoonImage];
}

const diningImage = document.getElementById("dining-image");
let currentDiningImage = 0;

const diningDots = document.querySelectorAll("#dining-dots span");

function updateDiningDots() {
  diningDots.forEach((dot, index) => {
    dot.classList.toggle("active", index === currentDiningImage);
  });
}

function nextDiningImage() {
  currentDiningImage++;

  if (currentDiningImage >= diningImages.length) {
    currentDiningImage = 0;
  }
  diningImage.src = diningImages[currentDiningImage];
  updateDiningDots();
}

function previousDiningImage() {
  currentDiningImage--;

  if (currentDiningImage < 0) {
    currentDiningImage = diningImages.length - 1;
  }
  diningImage.src = diningImages[currentDiningImage];
  updateDiningDots();
}

const scubadivingImage = document.getElementById("scubadiving-Image");
let currentscubadivingImage = 0;

const scubadivingDots = document.querySelectorAll("#scubadiving-dots span");

function nextScubadivingImage() {
  currentscubadivingImage++;

  if (currentscubadivingImage >= scubadivingImages.length) {
    currentscubadivingImage = 0;
  }
  scubadivingImage.src = scubadivingImages[currentscubadivingImage];
  updatescubadivingDots();
}

function previousScubadivingImage() {
  currentscubadivingImage--;

  if (currentscubadivingImage < 0) {
    currentscubadivingImage = scubadivingImages.length - 1;
  }

  scubadivingImage.src = scubadivingImages[currentscubadivingImage];
  updatescubadivingDots();
}

function updatescubadivingDots() {
  scubadivingDots.forEach((dot, index) => {
    dot.classList.toggle("active", index === currentscubadivingImage);
  });
}

const cinemaImage = document.getElementById("cinema-image");
let currentcinemaImage = 0;

const cinemaDots = document.querySelectorAll("#cinema-dots span");

function nextCinemaImage() {
  currentcinemaImage++;

  if (currentcinemaImage >= cinemaImages.length) {
    currentcinemaImage = 0;
  }

  cinemaImage.src = cinemaImages[currentcinemaImage];
  updatecinemaDots();
}

function previousCinemaImage() {
  currentcinemaImage--;

  if (currentcinemaImage < 0) {
    currentcinemaImage = cinemaImages.length - 1;
  }

  cinemaImage.src = cinemaImages[currentcinemaImage];
  updatecinemaDots();
}

function updatecinemaDots() {
  cinemaDots.forEach((dot, index) => {
    dot.classList.toggle("active", index === currentcinemaImage);
  });
}

const honeymoonerImage = document.getElementById("honeymooner-image");
let currenthoneymoonerImage = 0;
const honeymoonerDots = document.querySelectorAll("#honeymooner-dots span");

function nextHoneymoonerImage() {
  currenthoneymoonerImage++;

  if (currenthoneymoonerImage >= honeymoonerImages.length) {
    currenthoneymoonerImage = 0;
  }

  honeymoonerImage.src = honeymoonerImages[currenthoneymoonerImage];
  updatehoneymoonerDots();
}

function previousHoneymoonerImage() {
  currenthoneymoonerImage--;

  if (currenthoneymoonerImage < 0) {
    currenthoneymoonerImage = honeymoonerImages.length - 1;
  }

  honeymoonerImage.src = honeymoonerImages[currenthoneymoonerImage];
  updatehoneymoonerDots();
}

function updatehoneymoonerDots() {
  honeymoonerDots.forEach((dot, index) => {
    dot.classList.toggle("active", index === currenthoneymoonerImage);
  });
}
