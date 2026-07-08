<?= $this->include('layout/tourist-header') ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rental Details | TravelEase Camiguin</title>

<!-- Bootstrap & FontAwesome -->
<link rel="stylesheet" href="<?= base_url('public/assets/bootstrap/css/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/assets/fontawesome/css/all.min.css') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    height: 100%;
}

body {
    background: linear-gradient(135deg, #f5f7fa 0%, #e8f0f5 100%);
    font-family: 'Poppins', sans-serif;
    min-height: 100%;
    display: flex;
    flex-direction: column;
}

.page-wrapper {
    padding-top: 120px;
    padding-bottom: 50px;
    flex: 1 0 auto;
}

footer {
    flex-shrink: 0;
    margin-top: auto;
}

.back-button {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #28a745;
    font-weight: 600;
    text-decoration: none;
    margin-bottom: 20px;
    transition: all 0.3s ease;
}

.back-button:hover {
    color: #1e7e34;
    transform: translateX(-5px);
}

.page-title {
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 30px;
    font-size: clamp(1.5rem, 4vw, 2rem);
    display: flex;
    align-items: center;
    gap: 12px;
}

.page-title i {
    color: #28a745;
}

.details-container {
    background: white;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    position: relative;
    overflow: hidden;
}

.details-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #28a745, #20c997, #17a2b8);
}

.status-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid #f0f0f0;
    flex-wrap: wrap;
    gap: 15px;
}

.rental-id-display {
    font-size: 1.3rem;
    font-weight: 700;
    color: #1a1a1a;
    display: flex;
    align-items: center;
    gap: 10px;
}

.rental-id-display i {
    color: #28a745;
}

.status-badge {
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 14px;
    text-transform: capitalize;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.status-badge.Pending {
    background: linear-gradient(135deg, #fff3cd 0%, #fef9e7 100%);
    color: #856404;
    border: 2px solid #ffc107;
}

.status-badge.Accepted {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    color: #155724;
    border: 2px solid #28a745;
}

.status-badge.Ongoing {
    background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
    color: #0c5460;
    border: 2px solid #17a2b8;
}

.status-badge.Completed {
    background: linear-gradient(135deg, #cce5ff 0%, #b8daff 100%);
    color: #004085;
    border: 2px solid #007bff;
}

.status-badge.Rejected,
.status-badge.Cancelled {
    background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
    color: #721c24;
    border: 2px solid #dc3545;
}

.section-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-title i {
    color: #28a745;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.info-item {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 12px;
    border-left: 4px solid #28a745;
    transition: all 0.3s ease;
}

.info-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.info-label {
    font-size: 13px;
    color: #666;
    font-weight: 500;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.info-label i {
    color: #28a745;
}

.info-value {
    font-size: 16px;
    color: #1a1a1a;
    font-weight: 600;
}

.motor-info-box {
    background: linear-gradient(135deg, #e8f5e9 0%, #f1f8f4 100%);
    padding: 25px;
    border-radius: 16px;
    margin-bottom: 30px;
    border: 2px solid rgba(40, 167, 69, 0.2);
}

.motor-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.motor-detail-item {
    display: flex;
    align-items: center;
    gap: 10px;
}

.motor-detail-item i {
    color: #28a745;
    font-size: 1.1em;
    width: 20px;
}

.motor-detail-item span {
    color: #333;
    font-weight: 500;
}

.total-section {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    padding: 25px;
    border-radius: 16px;
    color: white;
    text-align: center;
    margin: 30px 0;
}

.total-label {
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 8px;
    opacity: 0.95;
}

.total-amount {
    font-size: 2.5rem;
    font-weight: 700;
}

.timeline {
    position: relative;
    padding: 20px 0;
}

.timeline-item {
    display: flex;
    gap: 20px;
    margin-bottom: 25px;
    position: relative;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: 19px;
    top: 40px;
    bottom: -25px;
    width: 2px;
    background: #e0e0e0;
}

.timeline-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
}

.timeline-content {
    flex: 1;
    background: #f8f9fa;
    padding: 15px;
    border-radius: 12px;
}

.timeline-title {
    font-weight: 600;
    color: #1a1a1a;
    margin-bottom: 5px;
}

.timeline-date {
    font-size: 13px;
    color: #666;
}

.action-buttons {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    flex-wrap: wrap;
}

.btn-action {
    flex: 1;
    min-width: 150px;
    padding: 14px 28px;
    border-radius: 50px;
    border: none;
    font-weight: 600;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.btn-back {
    background: #6c757d;
    color: white;
}

.btn-back:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

.btn-cancel {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    color: white;
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
}

.btn-cancel:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(220, 53, 69, 0.4);
}

.btn-print {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    color: white;
    box-shadow: 0 4px 12px rgba(23, 162, 184, 0.3);
}

.btn-print:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(23, 162, 184, 0.4);
}

@media (max-width: 767px) {
    .page-wrapper {
        padding-top: 100px;
        padding-bottom: 30px;
    }

    .details-container {
        padding: 25px 20px;
    }

    .status-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .info-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .motor-details {
        grid-template-columns: 1fr;
    }

    .total-amount {
        font-size: 2rem;
    }

    .action-buttons {
        flex-direction: column;
    }

    .btn-action {
        width: 100%;
    }
}
</style>
</head>
<body>

<div class="page-wrapper">
    <div class="container">
        <a href="<?= base_url('tourist/my-rentals') ?>" class="back-button">
            <i class="fa-solid fa-arrow-left"></i>
            Back to My Rentals
        </a>

        <h2 class="page-title">
            <i class="fa-solid fa-file-lines"></i>
            Rental Details
        </h2>

        <div class="details-container">
            <!-- STATUS HEADER -->
            <div class="status-header">
                <div class="rental-id-display">
                    <i class="fa-solid fa-hashtag"></i>
                    Rental ID: <?= esc($rental->rental_id) ?>
                </div>
                <span class="status-badge <?= esc($rental->rental_status) ?>">
                    <?php
                        $statusIcons = [
                            'Pending' => 'fa-clock',
                            'Accepted' => 'fa-check',
                            'Ongoing' => 'fa-motorcycle',
                            'Completed' => 'fa-flag-checkered',
                            'Rejected' => 'fa-xmark',
                            'Cancelled' => 'fa-ban'
                        ];
                        $icon = $statusIcons[$rental->rental_status] ?? 'fa-circle';
                    ?>
                    <i class="fa-solid <?= $icon ?>"></i>
                    <?= esc($rental->rental_status) ?>
                </span>
            </div>

            <!-- RENTAL INFORMATION -->
            <div class="section-title">
                <i class="fa-solid fa-calendar-days"></i>
                Rental Information
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">
                        <i class="fa-solid fa-calendar-days"></i>
                        Rental Date
                    </div>
                    <div class="info-value"><?= date('F d, Y', strtotime($rental->rental_date)) ?></div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <i class="fa-solid fa-calendar-check"></i>
                        Return Date
                    </div>
                    <div class="info-value"><?= date('F d, Y', strtotime($rental->return_date)) ?></div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <i class="fa-solid fa-clock"></i>
                        Duration
                    </div>
                    <div class="info-value"><?= esc($rental->rental_days) ?> Day(s)</div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <i class="fa-solid fa-layer-group"></i>
                        Quantity
                    </div>
                    <div class="info-value"><?= esc($rental->quantity) ?> Unit(s)</div>
                </div>
            </div>

            <!-- MOTOR INFORMATION -->
            <div class="section-title">
                <i class="fa-solid fa-motorcycle"></i>
                Motor Information
            </div>

            <div class="motor-info-box">
                <div class="motor-details">
                    <div class="motor-detail-item">
                        <i class="fa-solid fa-hashtag"></i>
                        <span><strong>Motor ID:</strong> <?= esc($rental->motor_id) ?></span>
                    </div>

                    <?php if (isset($motor)): ?>
                        <div class="motor-detail-item">
                            <i class="fa-solid fa-motorcycle"></i>
                            <span><strong>Type:</strong> <?= esc($motor->motor_type) ?></span>
                        </div>

                        <div class="motor-detail-item">
                            <i class="fa-solid fa-peso-sign"></i>
                            <span><strong>Price/Day:</strong> ₱<?= number_format($motor->price, 2) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- OWNER INFORMATION -->
            <?php if (isset($owner)): ?>
                <div class="section-title">
                    <i class="fa-solid fa-user-tie"></i>
                    Owner Information
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">
                            <i class="fa-solid fa-user"></i>
                            Full Name
                        </div>
                        <div class="info-value"><?= esc($owner->full_name) ?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">
                            <i class="fa-solid fa-briefcase"></i>
                            Business Name
                        </div>
                        <div class="info-value"><?= esc($owner->business_name ?? 'N/A') ?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">
                            <i class="fa-solid fa-phone"></i>
                            Contact Number
                        </div>
                        <div class="info-value"><?= esc($owner->contact_number ?? 'N/A') ?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">
                            <i class="fa-solid fa-location-dot"></i>
                            Business Address
                        </div>
                        <div class="info-value"><?= esc($owner->business_address ?? 'N/A') ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- TOTAL AMOUNT -->
            <div class="total-section">
                <div class="total-label">
                    <i class="fa-solid fa-receipt"></i> Total Amount
                </div>
                <div class="total-amount">₱<?= number_format($rental->total_amount, 2) ?></div>
            </div>

            <!-- BOOKING TIMELINE -->
            <div class="section-title">
                <i class="fa-solid fa-timeline"></i>
                Booking Timeline
            </div>

            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-icon">
                        <i class="fa-solid fa-plus"></i>
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-title">Booking Created</div>
                        <div class="timeline-date"><?= date('F d, Y h:i A', strtotime($rental->created_at ?? $rental->rental_date)) ?></div>
                    </div>
                </div>

                <?php if ($rental->rental_status !== 'Pending'): ?>
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <i class="fa-solid <?= in_array($rental->rental_status, ['Accepted', 'Ongoing', 'Completed']) ? 'fa-check' : 'fa-xmark' ?>"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">
                                <?= in_array($rental->rental_status, ['Accepted', 'Ongoing', 'Completed']) ? 'Booking Accepted' : 'Booking ' . $rental->rental_status ?>
                            </div>
                            <div class="timeline-date"><?= date('F d, Y h:i A', strtotime($rental->updated_at ?? 'now')) ?></div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($rental->rental_status === 'Completed'): ?>
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <i class="fa-solid fa-flag-checkered"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">Rental Completed</div>
                            <div class="timeline-date"><?= date('F d, Y', strtotime($rental->return_date)) ?></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="action-buttons">
                <button onclick="window.history.back()" class="btn-action btn-back">
                    <i class="fa-solid fa-arrow-left"></i>
                    Go Back
                </button>

                <button onclick="window.print()" class="btn-action btn-print">
                    <i class="fa-solid fa-print"></i>
                    Print Receipt
                </button>

                <?php if (in_array($rental->rental_status, ['Pending', 'Accepted'])): ?>
                    <button onclick="confirmCancel(<?= $rental->rental_id ?>)" class="btn-action btn-cancel">
                        <i class="fa-solid fa-ban"></i>
                        Cancel Rental
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- CANCEL CONFIRMATION MODAL -->
<div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none;">
            <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white; border-radius: 20px 20px 0 0;">
                <h5 style="display: flex; align-items: center; gap: 10px; margin: 0;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    Cancel Rental
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: brightness(0) invert(1);"></button>
            </div>
            <div class="modal-body" style="padding: 30px 25px;">
                <div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    <i class="fa-solid fa-circle-exclamation" style="color: #ffc107; margin-right: 10px;"></i>
                    <strong>Warning:</strong> This action cannot be undone.
                </div>
                <p>Are you sure you want to cancel this rental?</p>
                <p style="color: #6c757d; margin-bottom: 0;">You may be subject to cancellation fees depending on the rental policy.</p>
            </div>
            <div class="modal-footer" style="padding: 20px 25px; border-top: 2px solid #f0f0f0;">
                <button type="button" class="btn-action btn-back" data-bs-dismiss="modal" style="flex: none; min-width: auto;">
                    <i class="fa-solid fa-xmark"></i> No, Keep It
                </button>
                <form method="post" action="<?= base_url('tourist/cancel-rental/' . $rental->rental_id) ?>" style="display: inline;">
                    <button type="submit" class="btn-action btn-cancel" style="flex: none; min-width: auto;">
                        <i class="fa-solid fa-check"></i> Yes, Cancel
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>

<script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<script>
function confirmCancel(rentalId) {
    const cancelModal = new bootstrap.Modal(document.getElementById('cancelModal'));
    cancelModal.show();
}

// Print styling
window.addEventListener('beforeprint', function() {
    document.querySelector('.back-button').style.display = 'none';
    document.querySelector('.action-buttons').style.display = 'none';
});

window.addEventListener('afterprint', function() {
    document.querySelector('.back-button').style.display = 'inline-flex';
    document.querySelector('.action-buttons').style.display = 'flex';
});
</script>

</body>
</html>