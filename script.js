const galleryImage = document.getElementById("gallery-image");
let currentImage = 0;

const superiorGalleryImage = document.getElementById("superior-gallery-image");
let currentSuperiorImage = 0;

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

console.log(superiorImages);
