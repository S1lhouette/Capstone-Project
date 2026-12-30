function updateCount(type, change) {
    const countEl = document.getElementById(`${type}-count`);
    const inputEl = document.getElementById(type);
    let current = parseInt(countEl.textContent);
    current = Math.max(0, current + change);
    countEl.textContent = current;
    inputEl.value = current;
}

$(document).ready(function () {
    console.log("script.js loaded and document ready.");

    // Flatpickr initialization
    const durationInput = document.getElementById('duration');
    const startInput = document.getElementById('start_date'); 
    const endInput = document.getElementById('end_date');     

    flatpickr(durationInput, {
        dateFormat: "Y-m-d",
        mode: "range",
        minDate: "today",
        onChange: function (selectedDates) {
            if (selectedDates.length === 2) {
                startInput.value = selectedDates[0].toISOString().split('T')[0];
                endInput.value = selectedDates[1].toISOString().split('T')[0];
            } else {
                // Clear hidden date inputs if selection is incomplete
                startInput.value = '';
                endInput.value = '';
            }
        }
    });

    $('form').on('submit', async function (event) {
        event.preventDefault(); // Always prevent default form submission first

        console.log("Form submit intercepted by JavaScript for AJAX.");

        const localStartInput = document.getElementById('start_date');
        const localEndInput = document.getElementById('end_date');

        // Show the loading overlay immediately
        $('#loadingOverlay').addClass('visible');
        console.log("Loading overlay visible.");

        if (!localStartInput.value || !localEndInput.value) { 
            console.error("Validation Error: Please select a valid date range for your trip.");
            alert("Please select a valid date range for your trip.");
            $('#loadingOverlay').removeClass('visible');
            return;
        }

        const adultsCountEl = document.getElementById('adults-count');
        const adultsInputEl = document.getElementById('adults');

        if (!adultsCountEl || !adultsInputEl) {
            console.error("Validation Error: Adult count element or input not found. Please check the HTML IDs 'adults-count' and 'adults'.");
            $('#loadingOverlay').removeClass('visible');
            return;
        }

        const adultCount = parseInt(adultsInputEl.value, 10);
        if (isNaN(adultCount) || adultCount < 1) {
            console.error("Validation Error: At least one adult must be included in the trip.");
            alert("At least one adult must be included in the trip.");
            $('#loadingOverlay').removeClass('visible');
            return;
        }

        const form = $(this);
        const formData = form.serialize();

        try {
            const response = await $.ajax({
                url: form.attr('action'),
                method: form.attr('method'),
                data: formData,
                dataType: 'json',
            });

            console.log("AJAX Success! Response from server:");
            console.log(response);

            if (response.success && response.tripId) {
                console.log("Redirecting to results.php with tripID:", response.tripId);
                window.location.href = `/Capstone/Tourist/results.php?tripID=${response.tripId}`;
            } else {
                console.warn("AJAX Success, but server indicated failure or missing tripId.");
                alert('Failed to generate itinerary: ' + (response.message || 'Unknown error.'));
                console.error('Itinerary generation failed:', response.message);
                $('#loadingOverlay').removeClass('visible');
            }
        } catch (jqXHR) {
            console.error("AJAX Error occurred!");
            console.error("Status:", jqXHR.status);
            console.error("Response Text:", jqXHR.responseText);
            console.error("Error Thrown:", jqXHR.statusText);

            alert("An error occurred while generating the itinerary. Please try again. Check console for details.");
            $('#loadingOverlay').removeClass('visible');
        }
    }); 
}); 