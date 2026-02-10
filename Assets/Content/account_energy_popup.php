<div class="account-popup-content">
    <h3>Energy Usage</h3>
    <p>Log your energy input and output daily to keep your tracking accurate and consistent.</p>

    <?php if (!empty($energy_notice)): ?>
        <p class="account-energy-notice"><?php echo htmlspecialchars($energy_notice, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form method="POST" action="account.php" class="account-energy-form">
        <div class="mb-3">
            <label for="popup_date" class="form-label">Date</label>
            <input type="date" class="form-control" id="popup_date" name="date" required>
        </div>

        <div class="mb-3">
            <label for="popup_energy_input" class="form-label">Energy Input (kWh)</label>
            <input type="number" step="0.01" class="form-control" id="popup_energy_input" name="energy_input" required>
        </div>

        <div class="mb-3">
            <label for="popup_energy_output" class="form-label">Energy Output (kWh)</label>
            <input type="number" step="0.01" class="form-control" id="popup_energy_output" name="energy_output" required>
        </div>

        <button type="submit" name="log_energy" class="btn btn-primary">Save Data</button>
    </form>
</div>