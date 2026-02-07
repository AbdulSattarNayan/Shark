// js/Trip_planner.js

document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('tripForm');
  const addSpotBtn = document.getElementById('addSpotBtn');
  const resetBtn = document.getElementById('resetBtn');

  addSpotBtn.addEventListener('click', () => addSpotRow());
  resetBtn.addEventListener('click', resetPlanner);
  form.addEventListener('submit', submitTripToServer);

  addSpotRow(); // one default spot
});

function addSpotRow(data) {
  const list = document.getElementById('spotsList');
  const row = document.createElement('div');
  row.className = 'spot-row';

  row.innerHTML = `
    <input type="text" placeholder="Spot name" data-key="name" />
    <select data-key="day">
      <option value="1">Day 1</option>
      <option value="2">Day 2</option>
      <option value="3">Day 3</option>
      <option value="4">Day 4</option>
      <option value="5">Day 5</option>
    </select>
    <input type="time" data-key="time" />
    <button type="button" class="btn-small">Remove</button>
  `;

  const removeBtn = row.querySelector('.btn-small');
  removeBtn.addEventListener('click', () => row.remove());

  if (data) {
    row.querySelector('[data-key="name"]').value = data.name || '';
    row.querySelector('[data-key="day"]').value = data.day || '1';
    row.querySelector('[data-key="time"]').value = data.time || '';
  }

  list.appendChild(row);
}

async function submitTripToServer(ev) {
  ev.preventDefault();

  const title = document.getElementById('tripTitle').value.trim();
  const startDate = document.getElementById('startDate').value;
  const targetBudget = parseFloat(document.getElementById('targetBudget').value || '0');

  if (!title || !startDate) {
    alert('Trip title and start date are required.');
    return;
  }

  const spotRows = Array.from(document.querySelectorAll('#spotsList .spot-row'));
  if (spotRows.length === 0) {
    alert('Please add at least one spot.');
    return;
  }

  const spots = [];
  let maxDayIndex = 0;

  for (const row of spotRows) {
    const name = row.querySelector('[data-key="name"]').value.trim();
    const dayVal = row.querySelector('[data-key="day"]').value;
    const timeVal = row.querySelector('[data-key="time"]').value;

    if (!name) continue;

    const dayNum = parseInt(dayVal, 10) || 1;
    const dayIndex = dayNum - 1;

    if (dayIndex > maxDayIndex) {
      maxDayIndex = dayIndex;
    }

    spots.push({ name, dayIndex, time: timeVal });
  }

  if (spots.length === 0) {
    alert('Please enter at least one spot name.');
    return;
  }

  const start = new Date(startDate);
  const end = new Date(start);
  end.setDate(start.getDate() + maxDayIndex);
  const endDateStr = end.toISOString().slice(0, 10);

  try {
    const tripForm = new FormData();
    tripForm.append('trip_name', title);
    tripForm.append('start_date', startDate);
    tripForm.append('end_date', endDateStr);
    tripForm.append('currency', 'BDT');
    tripForm.append('destination', '');
    tripForm.append('target_budget', isNaN(targetBudget) ? '' : targetBudget.toString());

    const resTrip = await fetch('actions/create_trip.php', {
      method: 'POST',
      body: tripForm
    });

    const tripJson = await resTrip.json();

    if (!tripJson.success) {
      alert(tripJson.error || 'Failed to create trip.');
      return;
    }

    const tripId = tripJson.trip_id;

    for (const spot of spots) {
      const fd = new FormData();
      fd.append('trip_id', tripId);
      fd.append('day_index', spot.dayIndex);
      fd.append('start_time', spot.time || '');
      fd.append('end_time', '');
      fd.append('activity', spot.name);
      fd.append('location', '');
      fd.append('notes', 'Spot');

      await fetch('actions/add_itinerary.php', {
        method: 'POST',
        body: fd
      });
    }

    alert('Trip plan saved successfully.');
    resetPlanner();

  } catch (err) {
    console.error(err);
    alert('Network or server error while saving trip.');
  }
}

function resetPlanner() {
  document.getElementById('tripForm').reset();
  const list = document.getElementById('spotsList');
  list.innerHTML = '';
  addSpotRow();
}
