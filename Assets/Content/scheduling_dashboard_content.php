<?php
$appointment_notice = '';
require __DIR__ . '/scheduling_form_handler.php';

$upcoming_appointments = [];
$history_appointments = [];

if (isset($_SESSION['user_id'])) {
	try {
		$pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
		$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

		$upcoming_stmt = $pdo->prepare("SELECT appointment_type, preferred_date, preferred_time, status FROM appointments WHERE user_id = ? AND preferred_date >= CURDATE() ORDER BY preferred_date ASC, preferred_time ASC LIMIT 5");
		$upcoming_stmt->execute([$_SESSION['user_id']]);
		$upcoming_appointments = $upcoming_stmt->fetchAll(PDO::FETCH_ASSOC);

		$history_stmt = $pdo->prepare("SELECT appointment_type, preferred_date, preferred_time, status FROM appointments WHERE user_id = ? AND preferred_date < CURDATE() ORDER BY preferred_date DESC, preferred_time DESC LIMIT 5");
		$history_stmt->execute([$_SESSION['user_id']]);
		$history_appointments = $history_stmt->fetchAll(PDO::FETCH_ASSOC);
	} catch (PDOException $e) {
		$upcoming_appointments = [];
		$history_appointments = [];
	}
}

function format_appointment_type($type) {
	if ($type === 'installation') {
		return 'Installation';
	}
	if ($type === 'maintenance') {
		return 'Maintenance';
	}
	return 'Appointment';
}
?>

<section class="scheduling-page">
	<div class="scheduling-hero">
		<h1>Scheduling Dashboard</h1>
		<p class="scheduling-subtitle">Plan appointments, view alerts, and review your schedule at a glance.</p>
	</div>

	<div class="scheduling-container">
		<div class="scheduling-shell">
			<div class="scheduling-main">
				<section class="scheduling-panel scheduling-schedule">
					<h2>Schedule an Appointment</h2>
					<p>Book consultations, maintenance visits, and system reviews with our scheduling team.</p>
					<button class="btn btn-primary scheduling-button scheduling-open-modal" type="button">Schedule Now</button>
				</section>

				<section class="scheduling-panel scheduling-upcoming">
					<h2>Upcoming Appointments</h2>
					<?php if (!isset($_SESSION['user_id'])): ?>
						<p class="scheduling-locked">You must be logged in to view appointments.</p>
					<?php elseif (empty($upcoming_appointments)): ?>
						<p class="scheduling-locked">You have no upcoming appointments.</p>
					<?php else: ?>
						<?php foreach ($upcoming_appointments as $appointment): ?>
							<div class="scheduling-card">
								<div>
									<h3><?php echo htmlspecialchars(format_appointment_type($appointment['appointment_type']), ENT_QUOTES, 'UTF-8'); ?></h3>
									<p class="scheduling-meta">
										<?php echo htmlspecialchars(date('M j, Y', strtotime($appointment['preferred_date'])), ENT_QUOTES, 'UTF-8'); ?>
										• <?php echo htmlspecialchars(date('g:i A', strtotime($appointment['preferred_time'])), ENT_QUOTES, 'UTF-8'); ?>
									</p>
								</div>
								<span class="scheduling-status"><?php echo htmlspecialchars($appointment['status'], ENT_QUOTES, 'UTF-8'); ?></span>
							</div>
						<?php endforeach; ?>
					<?php endif; ?>
				</section>

				<section class="scheduling-panel scheduling-history">
					<h2>History</h2>
					<?php if (!isset($_SESSION['user_id'])): ?>
						<p class="scheduling-locked">You must be logged in to view history.</p>
					<?php elseif (empty($history_appointments)): ?>
						<p class="scheduling-locked">No previous appointments yet.</p>
					<?php else: ?>
						<?php foreach ($history_appointments as $appointment): ?>
							<div class="scheduling-history-item">
								<div>
									<h4><?php echo htmlspecialchars(format_appointment_type($appointment['appointment_type']), ENT_QUOTES, 'UTF-8'); ?></h4>
									<p class="scheduling-meta">
										<?php echo htmlspecialchars(date('M j, Y', strtotime($appointment['preferred_date'])), ENT_QUOTES, 'UTF-8'); ?>
										• <?php echo htmlspecialchars(date('g:i A', strtotime($appointment['preferred_time'])), ENT_QUOTES, 'UTF-8'); ?>
									</p>
								</div>
								<span class="scheduling-status"><?php echo htmlspecialchars($appointment['status'], ENT_QUOTES, 'UTF-8'); ?></span>
							</div>
						<?php endforeach; ?>
					<?php endif; ?>
				</section>
			</div>

			<aside class="scheduling-side">
				<section class="scheduling-panel scheduling-actions">
					<h2>Quick Actions</h2>
					<p class="scheduling-actions-text">Return to your overview or manage account settings.</p>
					<a class="btn btn-primary scheduling-button" href="account.php">Back to My Account</a>
				</section>
			</aside>
		</div>
	</div>

	<div class="scheduling-modal" id="schedulingModal" aria-hidden="true" data-autoshow="<?php echo $appointment_notice !== '' ? 'true' : 'false'; ?>">
		<div class="scheduling-modal__backdrop" data-modal-close></div>
		<div class="scheduling-modal__dialog scheduling-panel" role="dialog" aria-modal="true" aria-labelledby="schedulingModalTitle">
			<button class="scheduling-modal__close" type="button" data-modal-close aria-label="Close">&times;</button>
			<h2 id="schedulingModalTitle">Schedule an Appointment</h2>
			<p class="scheduling-subtitle">Choose the appointment type and let us know your preferred time.</p>
			<?php $form_action = 'schedulingdashboard.php'; ?>
			<?php require __DIR__ . '/scheduling_form_fields.php'; ?>
		</div>
	</div>
</section>

<script>
(() => {
	const modal = document.getElementById('schedulingModal');
	if (!modal) {
		return;
	}

	const openButton = document.querySelector('.scheduling-open-modal');
	const closeTargets = modal.querySelectorAll('[data-modal-close]');

	const openModal = () => {
		modal.classList.add('is-open');
		modal.setAttribute('aria-hidden', 'false');
		document.body.classList.add('modal-open');
	};

	const closeModal = () => {
		modal.classList.remove('is-open');
		modal.setAttribute('aria-hidden', 'true');
		document.body.classList.remove('modal-open');
	};

	if (openButton) {
		openButton.addEventListener('click', openModal);
	}

	closeTargets.forEach((target) => {
		target.addEventListener('click', closeModal);
	});

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape' && modal.classList.contains('is-open')) {
			closeModal();
		}
	});

	if (modal.dataset.autoshow === 'true') {
		openModal();
	}
})();
</script>