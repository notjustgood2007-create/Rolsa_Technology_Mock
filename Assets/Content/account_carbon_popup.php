<div class="account-popup-content">
    <h3>Carbon Footprint</h3>
    <p>Log your weekly activity to estimate emissions.</p>

    <?php if (!empty($carbon_notice)): ?>
        <p class="account-energy-notice"><?php echo htmlspecialchars($carbon_notice, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form class="account-admin-form is-visible" method="POST" action="account.php">
        <label class="account-admin-label" for="week_start_date">Week starting</label>
        <input id="week_start_date" name="week_start_date" class="account-admin-input" type="date" required>

        <label class="account-admin-label" for="electricity_kwh">Electricity (kWh)</label>
        <input id="electricity_kwh" name="electricity_kwh" class="account-admin-input" type="number" step="0.01" min="0" required>

        <label class="account-admin-label" for="gas_kwh">Gas (kWh)</label>
        <input id="gas_kwh" name="gas_kwh" class="account-admin-input" type="number" step="0.01" min="0" required>

        <label class="account-admin-label" for="vehicle_km">Kilometers drove this month (km)</label>
        <input id="vehicle_km" name="vehicle_km" class="account-admin-input" type="number" step="0.01" min="0" required>

        <button class="btn btn-primary account-admin-submit" type="submit" name="submit_carbon">Save Carbon Footprint</button>
    </form>
</div>