const fileInput = document.getElementById("files");
const chooseLabel = document.getElementById("choose-images-label");
const output = document.getElementById("result");
const addBtn = document.getElementById("add-btn");
const deleteBtn = document.getElementById("delete-btn");
const controlButtons = document.getElementById("control-buttons");
const confirmDeleteBtn = document.getElementById("confirm-delete");
const tripForm = document.getElementById("trip-form");

let allFiles = []; // To store all files
let deleteMode = false;

// Show/hide the Choose Images button based on image count
function updateChooseButton() {
    if (output && output.children.length > 0) {
        chooseLabel.style.display = 'none';
        fileInput.style.display = 'none';
    } else {
        chooseLabel.style.display = 'inline-flex';
        fileInput.style.display = '';
        controlButtons.style.display = "none";
    }
}

function displayImages(newFiles) {
    const fileArray = Array.from(newFiles);
    let i = 0;

    let clearTime = setInterval(() => {
        if (i >= fileArray.length) {
            clearInterval(clearTime);
            updateChooseButton();
            controlButtons.style.display = "block";
            return;
        }

        const file = fileArray[i];
        allFiles.push(file);
        const index = allFiles.length - 1;  // NEW: get index

        const reader = new FileReader();
        reader.onload = function (event) {
            const wrapper = document.createElement("div");
            wrapper.className = "image-wrapper";
            wrapper.dataset.index = index;  // NEW: store index

            const checkbox = document.createElement("input");
            checkbox.type = "checkbox";
            checkbox.className = "delete-checkbox";
            checkbox.style.display = deleteMode ? "block" : "none";

            const img = document.createElement("img");
            img.className = "thumbnail";
            img.src = event.target.result;

            wrapper.appendChild(checkbox);
            wrapper.appendChild(img);
            output.appendChild(wrapper);
        };
        reader.readAsDataURL(file);
        i++;
    }, 200);
}

fileInput.addEventListener("change", (e) => {
    const files = e.target.files;
    if (files.length > 0) {
        displayImages(files);
    }
    fileInput.value = ""; // ✅ IMPORTANT: clear after use
});

addBtn.addEventListener("click", () => {
    const newInput = document.createElement("input");
    newInput.type = "file";
    newInput.accept = "image/*";
    newInput.multiple = true;
    newInput.style.display = "none";
    document.body.appendChild(newInput);

    newInput.addEventListener("change", (e) => {
        const newFiles = e.target.files;
        if (newFiles.length > 0) {
            displayImages(newFiles);
        }
        document.body.removeChild(newInput);
    });

    newInput.click();
});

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
    const checkboxes = document.querySelectorAll(".delete-checkbox");
    const indexesToRemove = []; //new
    checkboxes.forEach(cb => {
        if (cb.checked) {
            const wrapper = cb.parentElement;
            const index = parseInt(wrapper.dataset.index, 10); // new Get index
            indexesToRemove.push(index); //new
            output.removeChild(wrapper);
        }
    });

    // Remove from allFiles (descending order to avoid index shift) (new)
    indexesToRemove.sort((a, b) => b - a);
    indexesToRemove.forEach(index => {
        allFiles.splice(index, 1);
    });

    // Re-index remaining wrappers (new)
    const wrappers = output.querySelectorAll(".image-wrapper");
    wrappers.forEach((wrapper, newIndex) => {
        wrapper.dataset.index = newIndex;
    });

    confirmDeleteBtn.style.display = "none";
    deleteMode = false;
    document.querySelectorAll(".delete-checkbox").forEach(cb => cb.style.display = "none");
    updateChooseButton();
});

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
  addSection();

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


tripForm.addEventListener("submit", function(e) {
  e.preventDefault();

  if (!validateFullForm()) {
    alert("Please complete all itinerary sections correctly.");
    return;
  }

  if (allFiles.length < 3) {
    alert("Please upload at least 3 images.");
    return;
  }

  const formData = new FormData();
  new FormData(tripForm).forEach((value, key) => {
    if (key !== "trip_images[]") {
      formData.append(key, value);
    }
  });
  allFiles.forEach(file => {
    formData.append("trip_images[]", file);
  });

  fetch(tripForm.action, {
    method: "POST",
    body: formData
  })
  .then(response => response.text())
  .then(data => {
    console.log("Server response:", data);
    alert("Trip submitted successfully!");
    window.location.href = "/Capstone/TourGuide/tourGuide.php";
  })
  .catch(error => {
    console.error("Error:", error);
    alert("Something went wrong!");
  });
});


