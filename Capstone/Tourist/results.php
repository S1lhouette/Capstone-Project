<?php
// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

$userID = $_SESSION['userID'] ?? null;

// Check if the user is logged in and has the role of 'Tourist'
if (!isset($_SESSION['userID']) || $_SESSION['userID'] != $userID || $_SESSION['role'] != 'Tourist') {
    header("Location: /Capstone/Main/login.php");
    exit();
}

// Function to format 24-hour time (HH:MM) to 12-hour (H:MM AM/PM)
function formatTimeForDisplay($time24h)
{
    if (empty($time24h)) {
        return ''; // Handle empty time gracefully
    }
    // Create a DateTime object from the 24-hour string
    // 'H:i' expects 24-hour format with leading zeros (e.g., "09:00", "13:30")
    $dateTime = DateTime::createFromFormat('H:i', $time24h);
    if ($dateTime) {
        // Format to 12-hour with AM/PM
        return $dateTime->format('g:i A'); // g for 1-12 hour, i for minutes, A for AM/PM
    }
    return htmlspecialchars($time24h); // Return original if format is unexpected
}

$tripId = isset($_GET['tripID']) ? trim($_GET['tripID']) : '';
if ($tripId === '') {
    die("Invalid trip ID.");
}

// Fetch itinerary request
$stmt = $dbConn->prepare("SELECT city, duration, title, pax, adultNum, childNum, elderlyNum FROM itineraryrequests WHERE tripID = ?");
$stmt->bind_param("s", $tripId);
$stmt->execute();
$stmt->bind_result($city, $duration, $title, $pax, $adultNum, $childNum, $elderlyNum);
if (!$stmt->fetch()) {
    die("Itinerary not found.");
}
$stmt->close();

// Fetch itinerary items, including latitude and longitude
// Ensure to select all necessary fields for display and sorting
$itemStmt = $dbConn->prepare("
    SELECT itemID, dayLabel, time, location, activityText, description, position, latitude, longitude
    FROM itineraryitems
    WHERE tripID = ?
    ORDER BY dayLabel, time ASC, position ASC
");
$itemStmt->bind_param("s", $tripId);
$itemStmt->execute();
$result = $itemStmt->get_result();

$itinerary = [];
while ($row = $result->fetch_assoc()) {
    $day = $row['dayLabel'];
    if (!isset($itinerary[$day])) {
        $itinerary[$day] = [];
    }
    $itinerary[$day][] = $row;
}
$itemStmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>


    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="/Capstone/Tourist/results.css">
    <script>
        let allMap;
        let dayMaps = {};
        let allMarkers = [];
        let dayMarkers = {};
        let infoWindow;

        function htmlspecialchars(str) {
            if (typeof str !== 'string') return str;
            return str.replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function formatTimeForDisplayJS(time24h) {
            if (!time24h || typeof time24h !== 'string') {
                return '';
            }
            const [hours, minutes] = time24h.split(':').map(Number);
            if (isNaN(hours) || isNaN(minutes)) {
                return time24h;
            }
            const dummyDate = new Date();
            dummyDate.setHours(hours, minutes, 0, 0);
            return dummyDate.toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
        }

        function isValidTime(timeString) {
            const regex12Hour = /^(0?\d|1[0-2]):[0-5]\d\s?[APap][Mm]$/;
            const regex24Hour = /^([01]?\d|2[0-3]):[0-5]\d$/;
            return regex12Hour.test(timeString) || regex24Hour.test(timeString);
        }

        function checkFormValidity(formId, saveButtonId, locationInputId, latHiddenId, lngHiddenId, timeInputId) {
            const $form = $(`#${formId}`);
            const $saveButton = $(`#${saveButtonId}`);
            const $locationInput = $(`#${locationInputId}`);
            const $latHidden = $(`#${latHiddenId}`);
            const $lngHidden = $(`#${lngHiddenId}`);
            const $timeInput = $(`#${timeInputId}`);

            const isLocationValid = $locationInput.val() && $latHidden.val() && $lngHidden.val();
            const isTimeValid = isValidTime($timeInput.val());
            const otherInputsFilled = $form.find('input[type="text"]:not(#edit-location-input, #add-location-input), textarea').filter(function () {
                return $.trim($(this).val()).length === 0;
            }).length === 0;

            if (isTimeValid) {
                $timeInput.removeClass('is-invalid').addClass('is-valid');
            } else {
                $timeInput.removeClass('is-valid').addClass('is-invalid');
            }

            if (isLocationValid) {
                $locationInput.removeClass('is-invalid').addClass('is-valid');
            } else {
                $locationInput.removeClass('is-valid').addClass('is-invalid');
            }

            $saveButton.prop('disabled', !(isLocationValid && isTimeValid && otherInputsFilled));
        }

        function initAllAutocompletes() {
            infoWindow = new google.maps.InfoWindow();

            // Initialize all maps (but only the visible one will show)
            initAllItineraryMap();
            <?php foreach ($itinerary as $day => $activities): ?>
                initDayMap('map-<?= preg_replace('/[^a-zA-Z0-9]/', '', $day) ?>', '<?= htmlspecialchars($day, ENT_QUOTES) ?>');
            <?php endforeach; ?>

            // --- Autocomplete for Edit Modal ---
            const editLocationInput = document.getElementById('edit-location-input');
            const editLatHidden = document.getElementById('edit-lat');
            const editLngHidden = document.getElementById('edit-lng');
            const saveEditButton = document.getElementById('saveEditButton');
            const editTimeInput = document.getElementById('edit-time');

            if (editLocationInput) {
                const editAutocomplete = new google.maps.places.Autocomplete(editLocationInput, {
                    types: ['establishment', 'geocode'],
                    componentRestrictions: { 'country': ['my'] }
                });

                editAutocomplete.addListener('place_changed', () => {
                    const place = editAutocomplete.getPlace();
                    if (place.geometry && place.geometry.location) {
                        editLatHidden.value = place.geometry.location.lat();
                        editLngHidden.value = place.geometry.location.lng();
                        editLocationInput.setCustomValidity('');
                    } else {
                        editLatHidden.value = '';
                        editLngHidden.value = '';
                        editLocationInput.setCustomValidity('Please select a valid location from the suggestions.');
                    }
                    checkFormValidity('editActivityForm', 'saveEditButton', 'edit-location-input', 'edit-lat', 'edit-lng', 'edit-time');
                });

                $('#editActivityForm input, #editActivityForm textarea').on('input change', function () {
                    checkFormValidity('editActivityForm', 'saveEditButton', 'edit-location-input', 'edit-lat', 'edit-lng', 'edit-time');
                });
                editTimeInput.addEventListener('blur', () => {
                    checkFormValidity('editActivityForm', 'saveEditButton', 'edit-location-input', 'edit-lat', 'edit-lng', 'edit-time');
                });
            }

            // --- Autocomplete for Add Modal ---
            const addLocationInput = document.getElementById('add-location-input');
            const addLatHidden = document.getElementById('add-lat');
            const addLngHidden = document.getElementById('add-lng');
            const saveAddButton = document.getElementById('saveAddButton');
            const addTimeInput = document.getElementById('add-time');

            if (addLocationInput) {
                const addAutocomplete = new google.maps.places.Autocomplete(addLocationInput, {
                    types: ['establishment', 'geocode'],
                    componentRestrictions: { 'country': ['my'] }
                });

                addAutocomplete.addListener('place_changed', () => {
                    const place = addAutocomplete.getPlace();
                    if (place.geometry && place.geometry.location) {
                        addLatHidden.value = place.geometry.location.lat();
                        addLngHidden.value = place.geometry.location.lng();
                        addLocationInput.setCustomValidity('');
                    } else {
                        addLatHidden.value = '';
                        addLngHidden.value = '';
                        addLocationInput.setCustomValidity('Please select a valid location from the suggestions.');
                    }
                    checkFormValidity('addActivityForm', 'saveAddButton', 'add-location-input', 'add-lat', 'add-lng', 'add-time');
                });

                $('#addActivityForm input, #addActivityForm textarea').on('input change', function () {
                    checkFormValidity('addActivityForm', 'saveAddButton', 'add-location-input', 'add-lat', 'add-lng', 'add-time');
                });
                addTimeInput.addEventListener('blur', () => {
                    checkFormValidity('addActivityForm', 'saveAddButton', 'add-location-input', 'add-lat', 'add-lng', 'add-time');
                });
            }
        }

        function initAllItineraryMap() {
            const mapOptions = {
                zoom: 12,
                center: { lat: 3.1390, lng: 101.6869 },
                mapTypeId: google.maps.MapTypeId.ROADMAP
            };
            allMap = new google.maps.Map(document.getElementById('allMap'), mapOptions);
            updateAllMap();
        }

        function initDayMap(mapId, day_label) {
            const mapOptions = {
                zoom: 12,
                center: { lat: 3.1390, lng: 101.6869 },
                mapTypeId: google.maps.MapTypeId.ROADMAP
            };
            dayMaps[day_label] = new google.maps.Map(document.getElementById(mapId), mapOptions);
            updateMapForDay(day_label);
        }

        function addMarker(map, position, title, content, isAllMap = false) {
            const marker = new google.maps.Marker({
                position: position,
                map: map,
                title: title
            });

            marker.addListener('click', () => {
                infoWindow.setContent(content);
                infoWindow.open(map, marker);
            });

            if (isAllMap) {
                allMarkers.push(marker);
            }
            return marker;
        }

        function clearMarkers(markersArray) {
            for (let i = 0; i < markersArray.length; i++) {
                markersArray[i].setMap(null);
            }
            markersArray.length = 0;
        }

        function updateAllMap() {
            clearMarkers(allMarkers);

            const bounds = new google.maps.LatLngBounds();
            const allActivityItems = [];

            $('.activity-list').each(function () {
                const day_label = $(this).data('day');
                $(this).find('.activity-item').each(function () {
                    const $item = $(this);
                    const lat = parseFloat($item.find('.location').data('lat'));
                    const lng = parseFloat($item.find('.location').data('lng'));
                    const locationName = $item.find('.location').text().trim();
                    const activityTime = $item.find('.time').text().trim();
                    const activity_text = $item.find('.activity').text().trim();
                    const description = $item.find('.description').text().trim();

                    if (!isNaN(lat) && !isNaN(lng)) {
                        allActivityItems.push({
                            lat: lat,
                            lng: lng,
                            location: locationName,
                            time: activityTime,
                            activity: activity_text,
                            description: description
                        });
                    }
                });
            });

            if (allActivityItems.length > 0) {
                allActivityItems.forEach(activity => {
                    const position = { lat: activity.lat, lng: activity.lng };
                    const content = `
                        <h6>${activity.location}</h6>
                        <p><strong>Time:</strong> ${activity.time}</p>
                        <p><strong>Activity:</strong> ${activity.activity}</p>
                        <p>${activity.description}</p>
                    `;
                    addMarker(allMap, position, activity.location, content, true);
                    bounds.extend(position);
                });
                allMap.fitBounds(bounds);
                if (allActivityItems.length === 1) {
                    allMap.setZoom(15);
                }
            } else {
                allMap.setCenter({ lat: 3.1390, lng: 101.6869 });
                allMap.setZoom(12);
            }
        }

        function updateMapForDay(day_label) {
            const map = dayMaps[day_label];
            if (!map) return;

            if (dayMarkers[day_label]) {
                clearMarkers(dayMarkers[day_label]);
            }
            dayMarkers[day_label] = [];

            const bounds = new google.maps.LatLngBounds();
            const activitiesForDay = [];

            $(`.activity-list[data-day='${day_label}']`).find('.activity-item').each(function () {
                const $item = $(this);
                const lat = parseFloat($item.find('.location').data('lat'));
                const lng = parseFloat($item.find('.location').data('lng'));
                const locationName = $item.find('.location').text().trim();
                const activityTime = $item.find('.time').text().trim();
                const activity_text = $item.find('.activity').text().trim();
                const description = $item.find('.description').text().trim();

                if (!isNaN(lat) && !isNaN(lng)) {
                    activitiesForDay.push({
                        lat: lat,
                        lng: lng,
                        location: locationName,
                        time: activityTime,
                        activity: activity_text,
                        description: description
                    });
                }
            });

            if (activitiesForDay.length > 0) {
                activitiesForDay.forEach(activity => {
                    const position = { lat: activity.lat, lng: activity.lng };
                    const content = `
                        <h6>${activity.location}</h6>
                        <p><strong>Time:</strong> ${activity.time}</p>
                        <p><strong>Activity:</strong> ${activity.activity}</p>
                        <p>${activity.description}</p>
                    `;
                    const marker = addMarker(map, position, activity.location, content);
                    dayMarkers[day_label].push(marker);
                    bounds.extend(position);
                });
                map.fitBounds(bounds);
                if (activitiesForDay.length === 1) {
                    map.setZoom(15);
                }
            } else {
                map.setCenter({ lat: 3.1390, lng: 101.6869 });
                map.setZoom(12);
            }
        }

        function convert24to12Hour(time24h) {
            if (!time24h) return '';
            const [hours, minutes] = time24h.split(':').map(Number);
            const date = new Date();
            date.setHours(hours, minutes, 0, 0);
            return date.toLocaleString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true });
        }

        function convert12to24Hour(time12h) {
            if (!time12h) return '';
            const date = new Date(`2000/01/01 ${time12h}`);
            if (isNaN(date.getTime())) {
                const parts = time12h.match(/^(\d{1,2}):(\d{2})$/);
                if (parts) {
                    let h = parseInt(parts[1], 10);
                    let m = parseInt(parts[2], 10);
                    if (h >= 0 && h <= 23 && m >= 0 && m <= 59) {
                        return `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`;
                    }
                }
                return '';
            }
            return date.toLocaleString('en-US', { hour: '2-digit', minute: '2-digit', hour12: false });
        }

        // Tab switching logic for maps
        $(function () {
            $('.map-tab-btn').on('click', function () {
                const target = $(this).data('target');
                $('.map-tab-btn').removeClass('active');
                $(this).addClass('active');
                $('.tab-map-pane').hide();
                $(target).show();

                // Trigger resize for Google Maps when tab is shown
                if (target === '#allMapTab') {
                    if (allMap) {
                        google.maps.event.trigger(allMap, 'resize');
                        updateAllMap();
                    }
                } else {
                    // Find the day label from the tab id
                    const day_label = $(this).data('day_label');
                    if (day_label && dayMaps[day_label]) {
                        google.maps.event.trigger(dayMaps[day_label], 'resize');
                        updateMapForDay(day_label);
                    }
                }
            });

            // Show the first tab and its content by default
            $('.map-tab-btn').first().addClass('active');
            $('.tab-map-pane').hide();
            $($('.map-tab-btn').first().data('target')).show();
        });
    </script>
    <script>
        function googleMapsInitWrapper() {
            if (document.readyState === "complete" || document.readyState === "interactive") {
                setTimeout(initAllAutocompletes, 1);
            } else {
                document.addEventListener("DOMContentLoaded", initAllAutocompletes);
            }
        }
    </script>
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAYilUaTU1T-oOkG7hlSl1bvOy3-oGbTJo&libraries=places&callback=googleMapsInitWrapper">
        </script>
</head>

<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/header.php'; ?>
    <main>
        <div class="container">
            <h1><?= htmlspecialchars($title) ?></h1>
            <p>City: <?= htmlspecialchars($city) ?> | Days: <?= $duration ?></p>
            <p>
                <strong>Total Pax:</strong> <?= $pax ?> |
                <strong>Adults:</strong> <?= $adultNum ?> |
                <strong>Children:</strong> <?= $childNum ?> |
                <strong>Elderlies:</strong> <?= $elderlyNum ?>
            </p>

            <div class="tabbed-maps-row">
                <div class="itinerary-col">
                    <?php foreach ($itinerary as $day => $activities): ?>
                        <div class="day-section">
                            <h2><?= htmlspecialchars($day) ?></h2>
                            <ul class="activity-list" data-day="<?= htmlspecialchars($day) ?>">
                                <?php foreach ($activities as $activity): ?>
                                    <li class="activity-item" data-id="<?= $activity['itemID'] ?>">
                                        <span class="time"
                                            data-raw-time="<?= htmlspecialchars($activity['time']) ?>"><?= formatTimeForDisplay($activity['time']) ?></span>
                                        <span class="location" data-lat="<?= htmlspecialchars($activity['latitude'] ?? '') ?>"
                                            data-lng="<?= htmlspecialchars($activity['longitude'] ?? '') ?>"><?= htmlspecialchars($activity['location']) ?></span><br>
                                        <span class="activity"><?= htmlspecialchars($activity['activityText']) ?></span><br>
                                        <span class="description"><?= htmlspecialchars($activity['description']) ?></span><br>

                                        <button class="edit-btn btn btn-sm btn-outline-primary mt-2">Edit</button>
                                        <button class="delete-btn btn btn-sm btn-outline-danger mt-2">Delete</button>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <button class="add-activity-btn btn btn-success mt-3" data-day="<?= htmlspecialchars($day) ?>">+
                                Add
                                New
                                Activity</button>
                        </div>
                        <hr>
                    <?php endforeach; ?>
                </div>
                <div class="maps-col">
                    <!-- Map Tabs -->
                    <ul class="nav nav-tabs mb-3" id="mapTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link map-tab-btn active" id="allMap-tab" data-bs-toggle="tab"
                                data-target="#allMapTab" type="button" role="tab" aria-controls="allMapTab"
                                aria-selected="true">All Places</button>
                        </li>
                        <?php foreach ($itinerary as $day => $activities): ?>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link map-tab-btn"
                                    id="map-<?= preg_replace('/[^a-zA-Z0-9]/', '', $day) ?>-tab" data-bs-toggle="tab"
                                    data-target="#mapTab-<?= preg_replace('/[^a-zA-Z0-9]/', '', $day) ?>" type="button"
                                    role="tab" aria-controls="mapTab-<?= preg_replace('/[^a-zA-Z0-9]/', '', $day) ?>"
                                    aria-selected="false"
                                    data-daylabel="<?= htmlspecialchars($day, ENT_QUOTES) ?>"><?= htmlspecialchars($day) ?></button>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-map-pane" id="allMapTab" style="display: none;">
                            <div id="allMap" class="map-container"></div>
                        </div>
                        <?php foreach ($itinerary as $day => $activities): ?>
                            <div class="tab-map-pane" id="mapTab-<?= preg_replace('/[^a-zA-Z0-9]/', '', $day) ?>"
                                style="display: none;">
                                <div id="map-<?= preg_replace('/[^a-zA-Z0-9]/', '', $day) ?>" class="day-map"></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <br>
                    <hr>
                    <br>
                    <div id="itinerary-actions" class="container m-2" style="margin-top: 20px; text-align: center;">
                        <h6>Ready to Travel? GOLAH share your itinerary!</h6><br>
                        <button id="deleteItineraryBtn" class="btn btn-danger">Delete Entire Itinerary</button>
                        <button id="printItineraryBtn" class="btn btn-primary">Print Itinerary</button>
                    </div>
                    <br>
                </div>
            </div>
        </div>


        <div class="modal fade" id="editActivityModal" tabindex="-1" aria-labelledby="editActivityModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form id="editActivityForm">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editActivityModalLabel">Edit Activity</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="edit-id">
                            <input type="hidden" id="edit-request-id" value="<?= htmlspecialchars($tripId) ?>">
                            <div class="mb-3">
                                <label for="edit-time" class="form-label">Time</label>
                                <input type="text" class="form-control" id="edit-time" placeholder="HH:MM AM/PM"
                                    required pattern="^(0?\d|1[0-2]):[0-5]\d\s[APap][Mm]$|^([01]?\d|2[0-3]):[0-5]\d$">
                            </div>
                            <div class="mb-3">
                                <label for="edit-location-input" class="form-label">Location</label>
                                <input type="text" id="edit-location-input" class="form-control"
                                    placeholder="Search for a location" required>
                                <input type="hidden" id="edit-lat">
                                <input type="hidden" id="edit-lng">
                                <div class="invalid-feedback">Please select a valid location from the suggestions.</div>
                            </div>
                            <div class="mb-3">
                                <label for="edit-activity" class="form-label">Activity</label>
                                <input type="text" class="form-control" id="edit-activity" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit-description" class="form-label">Description</label>
                                <textarea class="form-control" id="edit-description" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary" id="saveEditButton" disabled>Save
                                changes</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="addActivityModal" tabindex="-1" aria-labelledby="addActivityModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form id="addActivityForm">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addActivityModalLabel">Add Activity</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="add-day">
                            <input type="hidden" id="add-request-id" value="<?= htmlspecialchars($tripId) ?>">

                            <div class="mb-3">
                                <label for="add-time" class="form-label">Time</label>
                                <input type="text" class="form-control" id="add-time" placeholder="HH:MM AM/PM" required
                                    pattern="^(0?\d|1[0-2]):[0-5]\d\s[APap][Mm]$|^([01]?\d|2[0-3]):[0-5]\d$">
                            </div>

                            <div class="mb-3">
                                <label for="add-location-input" class="form-label">Location</label>
                                <input type="text" id="add-location-input" class="form-control"
                                    placeholder="Search for a location" required>
                                <input type="hidden" id="add-lat">
                                <input type="hidden" id="add-lng">
                                <div class="invalid-feedback">Please select a valid location from the suggestions.</div>
                            </div>

                            <div class="mb-3">
                                <label for="add-activity" class="form-label">Activity</label>
                                <input type="text" class="form-control" id="add-activity" required>
                            </div>

                            <div class="mb-3">
                                <label for="add-description" class="form-label">Description</label>
                                <textarea class="form-control" id="add-description" rows="3" required></textarea>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary" id="saveAddButton" disabled>Add</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>



    <script>
        // Function to render activities for a specific day
        function renderDayActivities(day_label, activities) {
            const $activityList = $(`.activity-list[data-day='${day_label}']`);
            $activityList.empty(); // Clear existing activities

            // Sort activities by time before rendering
            activities.sort((a, b) => {
                // Handle potential null or undefined for time
                const timeA = a.time || '00:00';
                const timeB = b.time || '00:00';
                return timeA.localeCompare(timeB);
            });

            activities.forEach(activity => {
                const item = `
                    <li class="activity-item" data-id="${activity.itemID}">
                        <span class="time">${formatTimeForDisplayJS(activity.time)}</span>
                        <span class="location" data-lat="${htmlspecialchars(activity.latitude ?? '')}"
                            data-lng="${htmlspecialchars(activity.longitude ?? '')}">${htmlspecialchars(activity.location)}</span><br>
                        <span class="activity">${htmlspecialchars(activity.activityText)}</span><br>
                        <span class="description">${htmlspecialchars(activity.description)}</span><br>
                        <button class="edit-btn btn btn-sm btn-outline-primary mt-2">Edit</button>
                        <button class="delete-btn btn btn-sm btn-outline-danger mt-2">Delete</button>
                    </li>`;
                $activityList.append(item);
            });
            updateMapForDay(day_label);
            updateAllMap();
        }

        $(function () {
            // Initialize Sortable
            $(".activity-list").sortable({
                connectWith: ".activity-list", // Allow drag between lists
                placeholder: "sortable-placeholder",
                update: function (event, ui) {
                    const $item = ui.item;
                    const itemId = $item.data('id');
                    const newDay = $item.closest('.activity-list').data('day');
                    const tripId = <?= json_encode($tripId) ?>;
                    const originalDay = ui.sender ? ui.sender.data('day') : newDay;

                    const newOrderListIds = $item.closest('.activity-list').sortable('toArray', {
                        attribute: 'data-id'
                    });

                    $.ajax({
                        url: 'updatePositions.php',
                        method: 'POST',
                        data: {
                            tripId,
                            moved_item_id: itemId,
                            new_day: newDay,
                            original_day: originalDay,
                            new_order: newOrderListIds
                        },
                        success: function (response) {
                            let data;
                            try {
                                data = typeof response === "object" ? response : JSON.parse(response);
                            } catch (e) {
                                alert('Error updating activity: Invalid server response.');
                                return;
                            }
                            if (data.status === 'success') {
                                // Fetch and re-render activities for both affected days
                                // 1. Update new day
                                $.ajax({
                                    url: 'fetchDayActivities.php',
                                    method: 'GET',
                                    data: {
                                        tripID: tripId,
                                        dayLabel: newDay
                                    },
                                    success: function (res) {
                                        let result;
                                        try {
                                            result = typeof res === "object" ? res : JSON.parse(res);
                                        } catch (e) {
                                            alert('Failed to refresh activities for new day.');
                                            return;
                                        }
                                        if (result.success) {
                                            renderDayActivities(newDay, result.activities);
                                        }
                                    }
                                });
                                // 2. If moved between days, update original day too
                                if (ui.sender && originalDay !== newDay) {
                                    $.ajax({
                                        url: 'fetchDayActivities.php',
                                        method: 'GET',
                                        data: {
                                            tripID: tripId,
                                            dayLabel: originalDay
                                        },
                                        success: function (res) {
                                            let result;
                                            try {
                                                result = typeof res === "object" ? res : JSON.parse(res);
                                            } catch (e) {
                                                alert('Failed to refresh activities for original day.');
                                                return;
                                            }
                                            if (result.success) {
                                                renderDayActivities(originalDay, result.activities);
                                            }
                                        }
                                    });
                                }
                                // Update maps
                                updateMapForDay(newDay);
                                if (ui.sender && originalDay !== newDay) {
                                    updateMapForDay(originalDay);
                                }
                                updateAllMap();
                            } else {
                                alert('Error updating activity: ' + data.message);
                            }
                        },
                        error: function () {
                            alert('Error communicating with server. Please try again.');
                        }
                    });
                }
            }).disableSelection();
        });

        // Handle 'Delete' button click
        $(document).on('click', '.delete-btn', function () {
            if (!confirm("Are you sure you want to delete this activity?")) return;

            const $item = $(this).closest('.activity-item');
            const itemId = $item.data('id');
            const dayLabel = $item.closest('.activity-list').data('day');

            $.post('deleteActivity.php', { itemId }, function (res) {
                let response;
                try {
                    response = typeof res === "object" ? res : JSON.parse(res);
                } catch (e) {
                    alert('Error deleting activity: Invalid server response.');
                    console.error('Delete Error: Invalid JSON', res);
                    return;
                }
                if (response.success) {
                    $item.remove();
                    console.log('Activity deleted:', response.message);
                    updateMapForDay(dayLabel); // Update map for the affected day
                    updateAllMap(); // Update the main map as well
                } else {
                    alert('Error deleting activity: ' + response.message);
                    console.error('Delete Error:', response.message);
                }
            }).fail(function (jqXHR, textStatus, errorThrown) {
                console.error("AJAX error: " + textStatus, errorThrown);
                alert("An error occurred during the delete operation.");
            });
        });

        $('#deleteItineraryBtn').on('click', function () {
            if (!confirm("Are you absolutely sure you want to delete this entire itinerary? This action cannot be undone.")) {
                return;
            }

            const tripId = <?= json_encode($tripId) ?>;

            $.ajax({
                url: 'deleteItinerary.php',
                method: 'POST',
                data: { tripId: tripId },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        alert(response.message);
                        window.location.href = '/Capstone/Tourist/tourist.php';
                    } else {
                        alert('Error deleting itinerary: ' + response.message);
                        console.error('Delete Itinerary Error:', response.message);
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.error("AJAX error deleting itinerary: " + textStatus, errorThrown);
                    alert("An error occurred during the delete operation. Please check the console for details.");
                }
            });
        });

        $('#printItineraryBtn').on('click', function () {
            window.print();
        });

        // --- Modal Event Listeners ---

        const addModalElement = document.getElementById('addActivityModal');
        const editModalElement = document.getElementById('editActivityModal');

        let addModal = addModalElement ? new bootstrap.Modal(addModalElement) : null;
        let editModal = editModalElement ? new bootstrap.Modal(editModalElement) : null;

        // Handle 'Edit' button click
        $(document).on('click', '.edit-btn', function () {
            const $item = $(this).closest('.activity-item');
            $item.addClass('editing'); // Add a class to the item being edited

            const locationSpan = $item.find('.location');

            const activityId = $item.data('id');
            let rawTime = $item.find('.time').data('raw-time');
            if (!rawTime) {
                // Fallback: get the text and try to convert it to 24-hour format if needed
                const timeText = $item.find('.time').text().trim();
                // Try to convert 12-hour to 24-hour if possible
                rawTime = convert12to24Hour(timeText) || timeText;
            }
            const activityLocationText = locationSpan.text().trim();
            const activityActivity = $item.find('.activity').text().trim();
            const activityDescription = $item.find('.description').text().trim();
            const activityLat = locationSpan.data('lat');
            const activityLng = locationSpan.data('lng');

            // Populate all fields for edit modal
            $('#edit-id').val(activityId);
            $('#edit-time').val(convert24to12Hour(rawTime));
            $('#edit-activity').val(activityActivity);
            $('#edit-description').val(activityDescription);
            $('#edit-location-input').val(activityLocationText);
            $('#edit-lat').val(activityLat);
            $('#edit-lng').val(activityLng);

            // Trigger input change to re-evaluate form validity
            $('#edit-location-input').trigger('change');
            $('#edit-time').trigger('change');
            $('#edit-activity').trigger('change');
            $('#edit-description').trigger('change');

            editModal.show();
        });

        // For the EDIT Modal: Reset state on hide
        $(editModalElement).on('hidden.bs.modal', function () {
            $('.activity-item.editing').removeClass('editing'); // Clean up the editing class
            // Clear validation states
            $('#editActivityForm input, #editActivityForm textarea').removeClass('is-valid is-invalid');
            $('#editActivityForm')[0].reset(); // Reset form fields
            $('#saveEditButton').prop('disabled', true); // Disable button
        });


        // For the ADD Modal: Clear fields on show
        $(addModalElement).on('shown.bs.modal', function () {
            $('#addActivityForm')[0].reset(); // Clear form fields
            $('#add-lat').val(''); // Ensure hidden lat/lng are clear
            $('#add-lng').val('');
            $('#saveAddButton').prop('disabled', true); // Disable button initially for Add
            // Clear validation states
            $('#addActivityForm input, #addActivityForm textarea').removeClass('is-valid is-invalid');
        });

        // Handle 'Add New Activity' button click
        $(document).on('click', '.add-activity-btn', function () {
            const day_label = $(this).data('day');
            $('#add-day').val(day_label); // Set the day for the new activity
            addModal.show();
        });

        // Handle Edit Form Submission
        $('#editActivityForm').submit(function (e) {
            e.preventDefault();
            const tripId = <?= json_encode($tripId) ?>;
            const itemId = $('#edit-id').val();
            const inputTime12h = $('#edit-time').val(); // Get the 12-hour input from the field
            const time24h = convert12to24Hour(inputTime12h); // CONVERT TO 24-HOUR FOR SERVER
            const location = $('#edit-location-input').val();
            const activity = $('#edit-activity').val();
            const description = $('#edit-description').val();
            const latitude = $('#edit-lat').val();
            const longitude = $('#edit-lng').val();
            const dayLabel = $('.activity-item.editing').closest('.activity-list').data('day'); // Get day from the item being edited

            if (!isValidTime(inputTime12h)) { // Validate the 12-hour input
                alert("Please enter a valid time in HH:MM AM/PM format (e.g., 09:00 AM) or HH:MM (e.g., 13:30).");
                return;
            }
            if (!time24h) { // Check if conversion failed
                alert("Failed to convert time to 24-hour format. Please check the time input.");
                return;
            }

            $.post('updateActivity.php', {
                tripID: tripId,
                itemID: itemId,
                time: time24h,
                location,
                activityText: activity,
                description,
                latitude,
                longitude
            }, function (res) {
                try {
                    const response = JSON.parse(res);
                    if (response.success) {
                        $.ajax({
                            url: 'fetchDayActivities.php',
                            method: 'GET',
                            data: {
                                tripID: tripId,
                                dayLabel: dayLabel
                            },
                            success: function (dayRes) {
                                console.log('Raw fetchDayActivities.php response:', dayRes);
                                let dayActivities;
                                try {
                                    if (typeof dayRes === "object") {
                                        dayActivities = dayRes; // Already parsed
                                    } else {
                                        dayActivities = JSON.parse(dayRes);
                                    }
                                } catch (e) {
                                    console.error('Failed to parse fetchDayActivities.php response as JSON:', e, dayRes);
                                    alert('Failed to refresh activities: Invalid server response.');
                                    editModal.hide();
                                    return;
                                }
                                if (dayActivities.success) {
                                    renderDayActivities(dayLabel, dayActivities.activities);
                                    editModal.hide();
                                    console.log('Activity updated and day re-rendered successfully.');
                                } else {
                                    console.error('Error re-fetching day activities:', dayActivities.message);
                                    alert('Activity updated, but failed to refresh display: ' + dayActivities.message);
                                    editModal.hide(); // Hide modal even if refresh fails
                                }
                            },
                            error: function (xhr, status, error) {
                                console.error('AJAX error re-fetching day activities:', error);
                                alert('Activity updated, but failed to refresh display due to network error.');
                                editModal.hide();
                            }
                        });
                    } else {
                        alert('Error updating activity: ' + response.message);
                        console.error('Update Error:', response.message);
                    }
                } catch (e) {
                    console.error("Unexpected error during UI update:", e, "Response:", res);
                    alert("An unexpected client-side error occurred. Check console for details.")
                }
            }).fail(function (jqXHR, textStatus, errorThrown) {
                console.error("AJAX error: " + textStatus, errorThrown, jqXHR.responseText);
                alert("An error occurred during the update. Check console for details.");
            });
        });

        // Handle Add Form Submission
        var tripId = <?= json_encode($tripId) ?>;

        $('#addActivityForm').submit(function (e) {
            e.preventDefault();

            const day = $('#add-day').val();
            const inputTime12h = $('#add-time').val();
            const time24h = convert12to24Hour(inputTime12h);
            const location = $('#add-location-input').val();
            const activity = $('#add-activity').val();
            const description = $('#add-description').val();
            const lat = $('#add-lat').val();
            const lng = $('#add-lng').val();

            if (!isValidTime(inputTime12h)) {
                alert("Please enter a valid time in HH:MM AM/PM format (e.g., 09:00 AM) or HH:MM (e.g., 13:30).");
                return;
            }
            if (!time24h) {
                alert("Failed to convert time to 24-hour format. Please check the time input.");
                return;
            }

            $.post('addActivity.php', {
                tripID: tripId,
                dayLabel: day,
                time: time24h,
                location: location,
                activityText: activity,
                description: description,
                latitude: lat,
                longitude: lng
            }, function (res) {
                let response;
                try {
                    // Try to parse as JSON, but check if it's actually JSON
                    if (typeof res === "object") {
                        response = res;
                    } else {
                        // Check if response looks like JSON
                        if (res.trim().startsWith('{') || res.trim().startsWith('[')) {
                            response = JSON.parse(res);
                        } else {
                            throw new Error("Server did not return JSON. Response: " + res);
                        }
                    }
                    if (response.success) {
                        // After successful addition, re-fetch activities for that day and re-render
                        $.ajax({
                            url: 'fetchDayActivities.php',
                            method: 'GET',
                            data: {
                                tripID: tripId,
                                dayLabel: day
                            },
                            success: function (dayRes) {
                                let dayActivities;
                                try {
                                    if (typeof dayRes === "object") {
                                        dayActivities = dayRes; // Already parsed
                                    } else if (dayRes.trim().startsWith('{') || dayRes.trim().startsWith('[')) {
                                        dayActivities = JSON.parse(dayRes);
                                    } else {
                                        throw new Error("Server did not return JSON. Response: " + dayRes);
                                    }
                                } catch (e) {
                                    console.error('Failed to parse fetchDayActivities.php response as JSON:', e, dayRes);
                                    alert('Failed to refresh activities: Invalid server response.');
                                    addModal.hide();
                                    return;
                                }
                                if (dayActivities.success) {
                                    renderDayActivities(day, dayActivities.activities);
                                    addModal.hide();
                                    console.log('Activity added and day re-rendered successfully.');
                                } else {
                                    console.error('Error re-fetching day activities:', dayActivities.message);
                                    alert('Activity added, but failed to refresh display: ' + dayActivities.message);
                                    addModal.hide(); // Hide modal even if refresh fails
                                }
                            },
                            error: function (xhr, status, error) {
                                console.error('AJAX error re-fetching day activities:', error);
                                alert('Activity added, but failed to refresh display due to network error.');
                                addModal.hide();
                            }
                        });
                    } else {
                        alert('Error adding activity: ' + response.message);
                        console.error('Add Error:', response.message);
                    }
                } catch (e) {
                    console.error("Unexpected error during UI update:", e, "Response:", res);
                    alert("Server error or invalid response. Please check your input and try again.");
                }
            }).fail(function (jqXHR, textStatus, errorThrown) {
                console.error("AJAX error: " + textStatus, errorThrown, jqXHR.responseText);
                alert("An error occurred during the add operation. Check console for details.");
            });
        });
    </script>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/footer.php'; ?>
</body>

</html>