let fileInput = document.getElementById("files");
const chooseLabel = document.getElementById("choose-images-label");
const output = document.getElementById("result");
const addBtn = document.getElementById("add-btn");
const deleteBtn = document.getElementById("delete-btn");
const controlButtons = document.getElementById("control-buttons");
const confirmDeleteBtn = document.getElementById("confirm-delete");

let deleteMode = false;
let allNewFiles = []; //

function attachFileInputHandler(input) {
  input.addEventListener("change", (e) => {
    const newFiles = Array.from(e.target.files);

    // Add to master list
    allNewFiles = allNewFiles.concat(newFiles);

    // Rebuild .files with everything
    const dt = new DataTransfer();
    allNewFiles.forEach(f => dt.items.add(f));
    input.files = dt.files;

    // Show previews for just the new ones
    displayImages(newFiles);

    updateChooseButton();
  });
}

function updateChooseButton() {
  const oldCount = document.querySelectorAll('#result img[data-path]').length;
  const newCount = allNewFiles.length;

  if (oldCount + newCount > 0) {
    chooseLabel.style.display = 'none';
    fileInput.style.display = 'none';
    controlButtons.style.display = "block";
  } else {
    chooseLabel.style.display = 'inline-flex';
    fileInput.style.display = '';
    controlButtons.style.display = "none";
  }
}

function displayImages(newFiles) {
  newFiles.forEach(file => {
    const index = allNewFiles.indexOf(file);

    const reader = new FileReader();
    reader.onload = function (event) {
      const wrapper = document.createElement("div");
      wrapper.className = "image-wrapper";

      const checkbox = document.createElement("input");
      checkbox.type = "checkbox";
      checkbox.className = "delete-checkbox";
      checkbox.style.display = deleteMode ? "block" : "none";

      const img = document.createElement("img");
      img.className = "thumbnail";
      img.src = event.target.result;

      wrapper.dataset.fileIndex = index;

      wrapper.appendChild(checkbox);
      wrapper.appendChild(img);
      output.appendChild(wrapper);
    };
    reader.readAsDataURL(file);
  });

  updateChooseButton();
}

// ✅ Initial state
updateChooseButton();
attachFileInputHandler(fileInput);

// ✅ Add More → open file dialog
addBtn.addEventListener("click", () => {
  fileInput.click();
});



// ✅ Toggle delete mode
deleteBtn.addEventListener("click", () => {
  deleteMode = !deleteMode;
  const checkboxes = document.querySelectorAll(".delete-checkbox");
  checkboxes.forEach(cb => {
    cb.style.display = deleteMode ? "block" : "none";
    cb.checked = false;
  });
  confirmDeleteBtn.style.display = deleteMode ? "inline-block" : "none";
});

confirmDeleteBtn.addEventListener("click", () => {
  const wrappers = document.querySelectorAll("#result .image-wrapper");
  const toDelete = [];

  wrappers.forEach(wrapper => {
    const cb = wrapper.querySelector(".delete-checkbox");
    if (cb && cb.checked) {
      toDelete.push(wrapper);
    }
  });

  toDelete.forEach(wrapper => {
    const img = wrapper.querySelector("img");
    if (img.dataset.path) {
    } else {
      // ✅ NEW image: remove from array too.
      const index = parseInt(wrapper.dataset.fileIndex, 10);
      allNewFiles[index] = null;
    }
    wrapper.remove();
  });

  // ✅ Clean up: remove gaps in array
  allNewFiles = allNewFiles.filter(f => f);

  // ✅ Reindex wrappers:
  const keptNew = document.querySelectorAll("#result .image-wrapper");
  let newIndex = 0;
  keptNew.forEach(wrapper => {
    const img = wrapper.querySelector("img");
    if (!img.dataset.path) {
      wrapper.dataset.fileIndex = newIndex;
      newIndex++;
    }
  });

  // ✅ Safely rebuild file input:
  const newInput = fileInput.cloneNode();
  const dt = new DataTransfer();
  allNewFiles.forEach(f => dt.items.add(f));
  newInput.files = dt.files;

  // ✅ fix for lost attributes:
  newInput.name = fileInput.name;
  newInput.multiple = fileInput.multiple;
  newInput.accept = fileInput.accept;

  fileInput.parentNode.replaceChild(newInput, fileInput);
  fileInput = newInput;

  attachFileInputHandler(fileInput);

  // ✅ Re-sync hidden input
  syncFinalImageList();

  confirmDeleteBtn.style.display = "none";
  deleteMode = false;
  updateChooseButton();
});

// ✅ Sync existing images paths for backend
function syncFinalImageList() {
  const keptOldImages = [];
  document.querySelectorAll('#result img').forEach(img => {
    if (img.dataset.path) {
      keptOldImages.push(img.dataset.path);
    }
  });
  document.getElementById('final_image_list').value = JSON.stringify(keptOldImages);
}

// ✅ On load & before submit
syncFinalImageList();


//-------------------------------------------

let sectionCount = 0;

function getAvailableDays(sectionIndex) {
  const duration = parseInt(document.getElementById('duration').value, 10) || 0;
  const sections = document.querySelectorAll("#sectionContainer > div");

  if (sectionIndex === 0) {
    return ['Day 1'];
  }

  // Find the last selected day before this section
  let lastDayNum = 1; // default
  for (let i = sectionIndex - 1; i >= 0; i--) {
    const dayValue = sections[i].querySelector('select[name="day[]"]').value;
    if (dayValue) {
      lastDayNum = parseInt(dayValue.replace('Day ', ''), 10);
      break;
    }
  }

  const available = [];

  if (lastDayNum <= duration) {
    available.push('Day ' + lastDayNum);
  }
  if (lastDayNum + 1 <= duration) {
    available.push('Day ' + (lastDayNum + 1));
  }

  return available;
}



function updateDayOptions() {
  const sections = document.querySelectorAll("#sectionContainer > div");
  sections.forEach((section, index) => {
    const select = section.querySelector('select[name="day[]"]');
    if (!select) return;

    const selectedValue = select.value;

    if (index === 0) {
      // First must always be Day 1
      select.innerHTML = '';
      const option = document.createElement('option');
      option.value = 'Day 1';
      option.textContent = 'Day 1';
      option.selected = true;
      select.appendChild(option);
      return;
    }

    select.innerHTML = '';

    const placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = '-- Select Day --';
    placeholder.disabled = true;
    placeholder.selected = true;
    select.appendChild(placeholder);

    const options = getAvailableDays(index);
    options.forEach(day => {
      const option = document.createElement('option');
      option.value = day;
      option.textContent = day;
      select.appendChild(option);
    });

    if (options.includes(selectedValue)) {
      select.value = selectedValue;
    } else {
      select.value = '';
    }
  });

  updateAddButtonState();
}

function validateLastSection() {
  const sections = document.querySelectorAll("#sectionContainer > div");
  const lastIndex = sections.length - 1;
  const lastSection = sections[lastIndex];
  if (!lastSection) return false;

  const daySelect = lastSection.querySelector('select[name="day[]"]');
  const timeInput = lastSection.querySelector('input[name="time_start[]"]');

  if (!daySelect || !daySelect.value || !timeInput || !timeInput.value) {
    return false;
  }

  const currentTime = timeInput.value;
  const currentDay = daySelect.value;

  for (let i = 0; i < lastIndex; i++) {
    const section = sections[i];
    const prevDay = section.querySelector('select[name="day[]"]').value;
    const prevTime = section.querySelector('input[name="time_start[]"]').value;

    if (prevDay === currentDay && currentTime <= prevTime) {
      return false;
    }
  }

  return true;
}

function updateAddButtonState() {
  const addBtn = document.querySelector('.add-button');
  if (!addBtn) return;

  if (validateLastSection()) {
    addBtn.classList.remove('disabled');
    addBtn.style.pointerEvents = 'auto';
    addBtn.style.opacity = '1';
    addBtn.style.cursor = 'pointer';
  } else {
    addBtn.classList.add('disabled');
    addBtn.style.pointerEvents = 'none';
    addBtn.style.opacity = '0.5';
    addBtn.style.cursor = 'not-allowed';
  }
}

function attachMonitoredListeners(section) {
  const daySelect = section.querySelector('select[name="day[]"]');
  const timeInput = section.querySelector('input[name="time_start[]"]');

  if (daySelect) {
    daySelect.addEventListener('change', () => {
      updateDayOptions();
      updateAddButtonState();
      updateSubmitButtonState();
    });
  }

  if (timeInput) {
    timeInput.addEventListener('input', () => {
      updateDayOptions();
      updateAddButtonState();
      updateSubmitButtonState();
    });
  }
}

function addSection() {
  sectionCount++;
  const template = document.getElementById("tripSectionTemplate");
  const clone = template.content.cloneNode(true);

  clone.querySelector("div[style*='font-weight: bold']").innerText = sectionCount;

  clone.querySelectorAll('input').forEach(input => input.value = '');
  const select = clone.querySelector('select[name="day[]"]');
  if (select) select.selectedIndex = 0;

  document.getElementById("sectionContainer").appendChild(clone);

  const lastSection = document.querySelectorAll("#sectionContainer > div");
  attachMonitoredListeners(lastSection[lastSection.length - 1]);

  updateDayOptions();
  updateAddButtonState();
  updateSubmitButtonState();
}

function renumberSections() {
  const sections = document.querySelectorAll("#sectionContainer > div");
  sectionCount = sections.length;
  sections.forEach((section, index) => {
    const numberLabel = section.querySelector("div[style*='font-weight: bold']");
    if (numberLabel) numberLabel.innerText = index + 1;
  });

  updateDayOptions();
  updateAddButtonState();
  updateSubmitButtonState();
}

document.addEventListener("click", function(event) {
  if (event.target.classList.contains("delete-itinerary-btn")) {
    const allSections = document.querySelectorAll("#sectionContainer > div");
    if (allSections.length <= 1) {
      alert("At least one section must remain.");
      return;
    }

    const section = event.target.closest("#sectionContainer > div");
    if (section) {
      section.remove();
      renumberSections();
    }
  }
});

window.onload = () => {
  // Count existing sections already output by PHP
  sectionCount = document.querySelectorAll("#sectionContainer > div").length;

  // Attach listeners to each
  document.querySelectorAll("#sectionContainer > div").forEach(section => {
    attachMonitoredListeners(section);
  });

  const addBtn = document.querySelector('.add-button');
  if (addBtn) {
    addBtn.addEventListener('click', function() {
      if (!this.classList.contains('disabled')) {
        addSection();
      }
    });
  }

  document.getElementById('duration').addEventListener('input', () => {
    updateDayOptions();
  });

  updateDayOptions();
  updateAddButtonState();
  updateSubmitButtonState();
};




function validateFullForm() {
  const sections = document.querySelectorAll("#sectionContainer > div");
  if (sections.length === 0) return false;

  let lastDayNumber = 0;
  let lastTime = '';
  const usedDays = new Set();

  for (let i = 0; i < sections.length; i++) {
    const daySelect = sections[i].querySelector('select[name="day[]"]');
    const timeInput = sections[i].querySelector('input[name="time_start[]"]');

    if (!daySelect || !daySelect.value || !timeInput || !timeInput.value) {
      return false;
    }

    const dayNumber = parseInt(daySelect.value.replace('Day ', ''), 10);
    const timeValue = timeInput.value;

    if (dayNumber < lastDayNumber) {
      return false;
    } else if (dayNumber === lastDayNumber && timeValue <= lastTime) {
      return false;
    }

    usedDays.add(dayNumber);

    lastDayNumber = dayNumber;
    lastTime = timeValue;
  }

  // No skipped days in between
  for (let d = 1; d <= lastDayNumber; d++) {
    if (!usedDays.has(d)) {
      return false;
    }
  }

  // Must use days up to duration
  const duration = parseInt(document.getElementById('duration').value, 10) || 0;
  if (lastDayNumber < duration) {
    return false;
  }

  return true;
}

function updateSubmitButtonState() {
  const submitBtn = document.getElementById('submitBtn');
  if (!submitBtn) return;

  if (validateFullForm()) {
    submitBtn.disabled = false;
    submitBtn.style.opacity = '1';
    submitBtn.style.cursor = 'pointer';
  } else {
    submitBtn.disabled = true;
    submitBtn.style.opacity = '0';
    submitBtn.style.cursor = 'not-allowed';
  }
}

document.querySelector('form').addEventListener('submit', function(e) {
  e.preventDefault();
  syncFinalImageList();

  if (!validateFullForm()) {
    alert("Please complete all itinerary sections correctly.");
    return;
  }

  
  const oldImages = JSON.parse(document.getElementById('final_image_list').value || '[]');
  const totalImages = oldImages.length + allNewFiles.length;

  if (totalImages < 3) {
    alert("Please upload at least 3 images.");
    return;
  }

  const form = this;
  const formData = new FormData(form);

  const submitBtn = document.getElementById('submitBtn');
  submitBtn.disabled = true;
  submitBtn.innerText = 'Saving...';

  fetch('/Capstone/TourGuide/updateTrip.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.text())
  .then(text => {
    document.body.insertAdjacentHTML('beforeend', text);
  })
  .catch(err => {
    alert('Something went wrong: ' + err);
  })
  .finally(() => {
    submitBtn.disabled = false;
    submitBtn.innerText = 'Save Changes';
  });
});
