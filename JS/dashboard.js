// js/dashboard.js

let currentTripId = null;
let currentSpot = null;
let currentFilter = "current";
let expenseChart = null;

document.addEventListener("DOMContentLoaded", () => {
    setActiveFilterLink(currentFilter);
    loadTrips(currentFilter);
    setupEvents();
});

function setupEvents() {
    // Sidebar filters (Profile + trip filters)
    document.querySelectorAll(".sidebar a[data-filter]").forEach(a => {
        a.addEventListener("click", function (e) {
            e.preventDefault();
            const filter = this.dataset.filter;
            currentFilter = filter;
            setActiveFilterLink(filter);

            if (filter === "profile") {
                loadProfileDashboard();
            } else {
                loadTrips(filter);
            }
        });
    });

    // Logout
    document.getElementById("logoutBtn").addEventListener("click", async (e) => {
        e.preventDefault();
        await fetch("auth/logout.php");
        window.location.href = "Login.php";
    });

    // Edit profile (open modal + preload data)
    const editBtn = document.getElementById("editProfileBtn");
    if (editBtn) {
        editBtn.addEventListener("click", async () => {
            try {
                const res = await fetch("auth/get_profile.php");
                const data = await res.json();

                if (!data.success) {
                    alert("Failed to load profile");
                    return;
                }

                const u = data.user;

                document.getElementById("editFirstName").value = u.first_name || "";
                document.getElementById("editLastName").value = u.last_name || "";
                document.getElementById("editEmail").value = u.email || "";

                document.getElementById("editProfileModal").classList.remove("hidden");

            } catch (err) {
                console.error(err);
                alert("Network error loading profile");
            }
            // Cancel Edit Profile modal
            const cancelBtn = document.getElementById("closeEditProfile");
            if (cancelBtn) {
                cancelBtn.addEventListener("click", () => {
                    document.getElementById("editProfileModal").classList.add("hidden");
                });
            }

        });
    }

    // Modal buttons
    document.getElementById("cancelModalBtn").addEventListener("click", closeExpenseModal);
    document.getElementById("addExpenseRowBtn").addEventListener("click", addExpenseRow);
    document.getElementById("saveExpensesBtn").addEventListener("click", saveExpensesForSpot);
}

function setActiveFilterLink(filter) {
    document.querySelectorAll(".sidebar a[data-filter]").forEach(a => {
        if (a.dataset.filter === filter) {
            a.classList.add("active-filter");
        } else {
            a.classList.remove("active-filter");
        }
    });

    const heading = document.getElementById("tripHeading");
    if (!heading) return;

    if (filter === "past") heading.textContent = "Past Trips";
    else if (filter === "upcoming") heading.textContent = "Upcoming Trips";
    else if (filter === "profile") heading.textContent = "Profile";
    else heading.textContent = "Current Trips";
}

// ============ PROFILE VIEW ============

async function loadProfileDashboard() {
    const tripDetails = document.getElementById("tripDetails");
    const profileDetails = document.getElementById("profileDetails");
    const tripListEl = document.getElementById("tripList");

    if (tripDetails) tripDetails.classList.add("hidden");
    if (tripListEl) {
        tripListEl.innerHTML = "";
        tripListEl.classList.add("hidden");
    }
    if (profileDetails) profileDetails.classList.remove("hidden");

    clearBudgetSummary();
    destroyExpenseChart();

    // reset profile text
    document.getElementById("profileName").textContent = "";
    document.getElementById("profileEmail").textContent = "";
    document.getElementById("statCurrentTrips").textContent = "0";
    document.getElementById("statPastTrips").textContent = "0";
    document.getElementById("statUpcomingTrips").textContent = "0";
    document.getElementById("nidInfo").textContent = "";

    // load user info
    try {
        const res = await fetch("auth/get_profile.php");
        const raw = await res.text();
        let data;

        try {
            data = JSON.parse(raw);
        } catch (e) {
            console.error("Profile JSON error:", raw);
            alert("Failed to parse profile data.");
            return;
        }

        if (!data.success) {
            alert(data.error || "Failed to load profile");
            return;
        }

        const u = data.user;

        const fullName = (u.first_name || "") + (u.last_name ? " " + u.last_name : "");
        document.getElementById("profileName").textContent = fullName || u.username || "User";
        document.getElementById("profileEmail").textContent = u.email || "";

        const photoImg = document.getElementById("profilePhoto");
        const placeholder = document.getElementById("profilePhotoPlaceholder");

        if (u.photo_path) {
            photoImg.src = u.photo_path;
            photoImg.style.display = "block";
            placeholder.style.display = "none";
        } else {
            photoImg.style.display = "none";
            // show first letter as placeholder
            const initial = (fullName || u.username || "?").trim().charAt(0).toUpperCase();
            placeholder.textContent = initial || "?";
            placeholder.style.display = "flex";
        }

        const nidInfoEl = document.getElementById("nidInfo");
        if (u.nid_file) {
            const fileName = u.nid_file.split("/").pop();
            nidInfoEl.innerHTML = `Stored document: <a href="${u.nid_file}" target="_blank">${fileName}</a>`;
        } else {
            nidInfoEl.textContent = "No NID / national document uploaded.";
        }

    } catch (err) {
        console.error(err);
        alert("Network error loading profile.");
    }

    // load trip counts using existing endpoint
    try {
        const currentRes = await fetch("actions/get_user_trips.php?filter=current");
        const currentData = await currentRes.json();
        if (currentData.success) {
            document.getElementById("statCurrentTrips").textContent = currentData.trips.length;
        }

        const pastRes = await fetch("actions/get_user_trips.php?filter=past");
        const pastData = await pastRes.json();
        if (pastData.success) {
            document.getElementById("statPastTrips").textContent = pastData.trips.length;
        }

        const upRes = await fetch("actions/get_user_trips.php?filter=upcoming");
        const upData = await upRes.json();
        if (upData.success) {
            document.getElementById("statUpcomingTrips").textContent = upData.trips.length;
        }

    } catch (err) {
        console.error("Error loading trip counts:", err);
    }
}

// ============ TRIP LIST + DETAILS ============

async function loadTrips(filterType) {
    const tripDetails = document.getElementById("tripDetails");
    const profileDetails = document.getElementById("profileDetails");
    const tripListEl = document.getElementById("tripList");
    const spotsBody = document.getElementById("spotsBody");
    const expenseBody = document.getElementById("expenseBody");

    if (profileDetails) profileDetails.classList.add("hidden");
    if (tripDetails) tripDetails.classList.remove("hidden");
    if (tripListEl) tripListEl.classList.remove("hidden");

    spotsBody.innerHTML = "";
    expenseBody.innerHTML = "";
    clearBudgetSummary();
    destroyExpenseChart();

    const res = await fetch(`actions/get_user_trips.php?filter=${encodeURIComponent(filterType)}`);
    const data = await res.json();

    if (!data.success) {
        tripListEl.innerHTML = `<p class="no-trip">${escapeHtml(data.error || "Failed to load trips")}</p>`;
        if (tripDetails) tripDetails.classList.add("hidden");
        return;
    }

    const trips = data.trips;
    tripListEl.innerHTML = "";

    if (!trips.length) {
        tripListEl.innerHTML = `<p class="no-trip">No trip</p>`;
        currentTripId = null;
        if (tripDetails) tripDetails.classList.add("hidden");
        return;
    }

    // we have at least one trip -> show details
    if (tripDetails) tripDetails.classList.remove("hidden");

    // Build list of trip pills
    trips.forEach((t, index) => {
        const btn = document.createElement("button");
        btn.className = "trip-item";
        btn.dataset.tripId = t.id;
        btn.textContent = `${t.trip_name} (${t.start_date} – ${t.end_date})`;
        if (index === 0) {
            btn.classList.add("active");
            currentTripId = t.id;
        }
        btn.addEventListener("click", () => {
            document.querySelectorAll(".trip-item").forEach(b => b.classList.remove("active"));
            btn.classList.add("active");
            loadTripDetails(t.id);
        });
        tripListEl.appendChild(btn);
    });

    // Load first trip by default
    if (currentTripId) {
        loadTripDetails(currentTripId);
    }
}

async function loadTripDetails(tripId) {
    currentTripId = tripId;

    const res = await fetch(`actions/get_trip_details.php?trip_id=${encodeURIComponent(tripId)}`);
    const data = await res.json();

    if (!data.success) {
        alert(data.error || "Failed to load trip details");
        return;
    }

    const spotsBody = document.getElementById("spotsBody");
    const expenseBody = document.getElementById("expenseBody");

    spotsBody.innerHTML = "";
    expenseBody.innerHTML = "";
    clearBudgetSummary();
    destroyExpenseChart();

    // Spots
    data.itinerary.forEach(item => {
        const row = document.createElement("tr");
        const checked = item.is_done == 1 ? "checked" : "";

        row.innerHTML = `
      <td>${escapeHtml(item.activity)}</td>
      <td>${item.start_time || ""}</td>
      <td>
        <input type="checkbox"
               class="spot-done"
               data-itin-id="${item.id}"
               data-spot-name="${escapeHtml(item.activity)}"
               ${checked} />
      </td>
    `;
        spotsBody.appendChild(row);
    });

    document.querySelectorAll(".spot-done").forEach(cb => {
        cb.addEventListener("change", onSpotCheckboxChange);
    });

    // Expenses + total
    let total = 0;

    data.expenses.forEach(exp => {
        const amount = Number(exp.amount) || 0;
        total += amount;

        const row = document.createElement("tr");
        row.innerHTML = `
      <td>${escapeHtml(exp.category)}</td>
      <td>${escapeHtml(exp.spot_name || "")}</td>
      <td>${amount.toFixed(2)}</td>
    `;
        expenseBody.appendChild(row);
    });

    const totalRow = document.createElement("tr");
    totalRow.innerHTML = `
    <td><strong>Total</strong></td>
    <td></td>
    <td><strong>${total.toFixed(2)}</strong></td>
  `;
    expenseBody.appendChild(totalRow);

    const targetBudget = data.trip && data.trip.target_budget
        ? Number(data.trip.target_budget)
        : 0;

    updateBudgetSummary(total, targetBudget);
    renderExpenseChart(data.expenses);
}

// ---------- Spot checkbox / modal ----------

function onSpotCheckboxChange(e) {
    const cb = e.target;
    const itinId = cb.dataset.itinId;
    const spotName = cb.dataset.spotName;

    if (!itinId) return;

    if (cb.checked) {
        currentSpot = { id: itinId, name: spotName };
        openExpenseModal(spotName);
    } else {
        markSpotDone(itinId, 0);
    }
}

function openExpenseModal(spotName) {
    const modal = document.getElementById("expenseModal");
    const title = document.getElementById("modalTitle");
    const rows = document.getElementById("expenseRows");

    title.textContent = `Add expenses for: ${spotName}`;
    rows.innerHTML = "";
    addExpenseRow();
    modal.classList.remove("hidden");
}

function closeExpenseModal() {
    const modal = document.getElementById("expenseModal");
    modal.classList.add("hidden");

    if (currentSpot) {
        const cb = document.querySelector(`.spot-done[data-itin-id="${currentSpot.id}"]`);
        if (cb && !cb.dataset.saved) {
            cb.checked = false;
        }
    }
    currentSpot = null;
}

function addExpenseRow() {
    const container = document.getElementById("expenseRows");
    const row = document.createElement("div");
    row.className = "expense-row";

    row.innerHTML = `
    <input type="text" placeholder="Expense sector" data-key="sector" />
    <input type="number" step="0.01" placeholder="Amount" data-key="amount" />
    <button type="button" class="btn-small-danger">X</button>
  `;

    row.querySelector(".btn-small-danger").addEventListener("click", () => {
        row.remove();
    });

    container.appendChild(row);
}

async function saveExpensesForSpot() {
    if (!currentTripId || !currentSpot) {
        closeExpenseModal();
        return;
    }

    const rows = Array.from(document.querySelectorAll("#expenseRows .expense-row"));
    const validRows = [];

    rows.forEach(r => {
        const sector = r.querySelector('[data-key="sector"]').value.trim();
        const amount = parseFloat(r.querySelector('[data-key="amount"]').value || "0");

        if (sector && amount > 0) {
            validRows.push({ sector, amount });
        }
    });

    if (!validRows.length) {
        alert("Please enter at least one expense row.");
        return;
    }

    try {
        for (const row of validRows) {
            const fd = new FormData();
            fd.append("trip_id", currentTripId);
            fd.append("category", row.sector);
            fd.append("spot_name", currentSpot.name);
            fd.append("amount", row.amount);
            fd.append("incurred_on", "");
            fd.append("payer", "");
            fd.append("notes", `Spot: ${currentSpot.name}`);

            await fetch("actions/add_expense.php", {
                method: "POST",
                body: fd
            });
        }

        await markSpotDone(currentSpot.id, 1);
        await loadTripDetails(currentTripId);

        const cb = document.querySelector(`.spot-done[data-itin-id="${currentSpot.id}"]`);
        if (cb) cb.dataset.saved = "1";

        closeExpenseModal();

    } catch (err) {
        console.error(err);
        alert("Failed to save expenses. Please try again.");
    }
}

async function markSpotDone(itinId, isDone) {
    const fd = new FormData();
    fd.append("id", itinId);
    fd.append("is_done", isDone ? "1" : "0");

    const res = await fetch("actions/mark_spot_done.php", {
        method: "POST",
        body: fd
    });
    const data = await res.json();

    if (!data.success) {
        alert(data.error || "Failed to update spot status");
    }
}

// ---------- Budget summary & chart ----------

function updateBudgetSummary(total, target) {
    const textEl = document.getElementById("budgetSummaryText");
    const decisionEl = document.getElementById("budgetDecisionText");
    if (!textEl || !decisionEl) return;

    decisionEl.className = "budget-decision";

    if (!target || target <= 0) {
        textEl.textContent = `Total spent: ${total.toFixed(2)} (no target budget set)`;
        decisionEl.textContent = "";
        return;
    }

    const diff = total - target;
    const ratio = total / target;

    let label = `Target budget: ${target.toFixed(2)} | Total spent: ${total.toFixed(2)} | Difference: ${diff.toFixed(2)}`;
    let decision = "";
    let cls = "budget-decision";

    if (ratio > 1.10) {
        decision = "Trip evaluation: Expensive – you spent more than your target budget.";
        cls += " expensive";
    } else if (ratio >= 0.8) {
        decision = "Trip evaluation: Perfect – your spending is close to your target budget.";
        cls += " perfect";
    } else {
        decision = "Trip evaluation: Excellent – you stayed well under your target budget.";
        cls += " excellent";
    }

    textEl.textContent = label;
    decisionEl.textContent = decision;
    decisionEl.className = cls;
}

function clearBudgetSummary() {
    const textEl = document.getElementById("budgetSummaryText");
    const decisionEl = document.getElementById("budgetDecisionText");
    if (textEl) textEl.textContent = "";
    if (decisionEl) {
        decisionEl.textContent = "";
        decisionEl.className = "budget-decision";
    }
}

function renderExpenseChart(expenses) {
    const canvas = document.getElementById("expenseChart");
    if (!canvas) return;

    const totals = {};
    expenses.forEach(exp => {
        const cat = exp.category || "Other";
        const amount = Number(exp.amount) || 0;
        if (!totals[cat]) totals[cat] = 0;
        totals[cat] += amount;
    });

    const labels = Object.keys(totals);
    const values = Object.values(totals);

    if (!labels.length) {
        destroyExpenseChart();
        return;
    }

    const ctx = canvas.getContext("2d");

    if (expenseChart) {
        expenseChart.destroy();
    }

    expenseChart = new Chart(ctx, {
        type: "pie",
        data: {
            labels,
            datasets: [{
                data: values,
                backgroundColor: [
                    "#6366F1", "#EC4899", "#10B981", "#F97316",
                    "#FACC15", "#3B82F6", "#14B8A6", "#A855F7"
                ]
            }]
        },
        options: {
            plugins: {
                legend: { position: "bottom" }
            }
        }
    });
}

function destroyExpenseChart() {
    if (expenseChart) {
        expenseChart.destroy();
        expenseChart = null;
    }
}

// Utility
function escapeHtml(str) {
    return String(str || "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("editProfileForm");
    if (!form) return;

    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const fd = new FormData(form);

        try {
            const res = await fetch("auth/update_profile.php", {
                method: "POST",
                body: fd
            });

            const text = await res.text();
            let data;

            try {
                data = JSON.parse(text);
            } catch {
                console.error("Invalid JSON:", text);
                alert("Server error");
                return;
            }

            if (data.success) {
                alert("Profile updated successfully");
                closeEditProfileModal(); // hide modal
                loadProfileDashboard(); // reload profile data
            } else {
                alert(data.error || "Profile update failed");
            }

        } catch (err) {
            console.error(err);
            alert("Network or server error");
        }
    });
});
