<?php
if (!isset($form_action)) {
    $form_action = 'schedulingform.php';
}
if (!isset($appointment_notice)) {
    $appointment_notice = '';
}
?>

<?php if ($appointment_notice !== ''): ?>
    <p class="scheduling-notice"><?php echo htmlspecialchars($appointment_notice, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<?php if (!isset($_SESSION['user_id'])): ?>
    <p class="scheduling-locked">You must be logged in to schedule an appointment.</p>
    <a class="btn btn-primary scheduling-button" href="login.php">Login to Continue</a>
<?php else: ?>
    <form method="POST" action="<?php echo htmlspecialchars($form_action, ENT_QUOTES, 'UTF-8'); ?>" class="scheduling-form">
        <div class="scheduling-field">
            <label for="appointment_type">Appointment Type</label>
            <select id="appointment_type" name="appointment_type" required>
                <option value="">Select a type</option>
                <option value="installation">Schedule an installation</option>
                <option value="maintenance">Schedule a maintenance (existing panels)</option>
            </select>
        </div>

        <div class="scheduling-field">
            <label for="preferred_date">Preferred Date</label>
            <input type="date" id="preferred_date" name="preferred_date" required>
        </div>

        <div class="scheduling-field">
            <label for="preferred_time">Preferred Time</label>
            <select id="preferred_time" name="preferred_time" required data-availability-endpoint="scheduling_time_slots.php">
                <option value="">Select a time</option>
                <option value="12:00:00" data-slot="12:00:00">12:00 PM</option>
                <option value="15:00:00" data-slot="15:00:00">3:00 PM</option>
                <option value="18:00:00" data-slot="18:00:00">6:00 PM</option>
                <option value="21:00:00" data-slot="21:00:00">9:00 PM</option>
            </select>
        </div>

        <div class="scheduling-field">
            <label for="notes">Notes (optional)</label>
            <textarea id="notes" name="notes" rows="4" maxlength="500" placeholder="Tell us anything we should know."></textarea>
        </div>

        <button class="btn btn-primary scheduling-button" type="submit" name="submit_appointment">Submit Request</button>
    </form>
    <script>
    (() => {
        const dateInput = document.getElementById('preferred_date');
        const timeSelect = document.getElementById('preferred_time');

        if (!dateInput || !timeSelect) {
            return;
        }

        const endpoint = timeSelect.dataset.availabilityEndpoint;
        const options = Array.from(timeSelect.querySelectorAll('option[data-slot]'));

        const resetSlots = () => {
            options.forEach((option) => {
                option.hidden = false;
                option.disabled = false;
            });
        };

        const updateSlots = async (selectedDate) => {
            resetSlots();

            if (!endpoint || !selectedDate) {
                return;
            }

            try {
                const response = await fetch(`${endpoint}?date=${encodeURIComponent(selectedDate)}`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    return;
                }

                const data = await response.json();
                const taken = Array.isArray(data.takenTimes) ? data.takenTimes : [];

                options.forEach((option) => {
                    if (taken.includes(option.dataset.slot)) {
                        option.hidden = true;
                        option.disabled = true;
                    }
                });

                if (timeSelect.value && taken.includes(timeSelect.value)) {
                    timeSelect.value = '';
                }
            } catch (error) {
                console.error('Unable to load time slots', error);
            }
        };

        dateInput.addEventListener('change', (event) => {
            updateSlots(event.target.value);
        });

        if (dateInput.value) {
            updateSlots(dateInput.value);
        }
    })();
    </script>
<?php endif; ?>
