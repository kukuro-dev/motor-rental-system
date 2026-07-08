<?= $this->include('layout/tourist-header') ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Rentals | TravelEase Camiguin</title>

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

.page-header {
    text-align: center;
    margin-bottom: 40px;
}

.page-title {
    font-weight: 700;
    color: #1a1a1a;
    font-size: clamp(1.8rem, 4vw, 2.5rem);
    text-shadow: 2px 2px 4px rgba(0,0,0,0.05);
    display: inline-flex;
    align-items: center;
    gap: 15px;
}

.page-title i {
    color: #28a745;
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.container-custom {
    max-width: 1200px;
    margin: auto;
    padding: 0 15px;
}

/* ALERTS */
.alert {
    border-radius: 12px;
    border: none;
    padding: 16px 20px;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    animation: slideDown 0.4s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.alert i {
    font-size: 1.2rem;
}

.alert-success {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    color: #155724;
}

.alert-danger {
    background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
    color: #721c24;
}

.alert-info {
    background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
    color: #0c5460;
}

/* FILTER TABS */
.filter-tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
    flex-wrap: wrap;
    justify-content: center;
}

.filter-btn {
    padding: 10px 24px;
    border-radius: 25px;
    border: 2px solid #e0e0e0;
    background: white;
    color: #666;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 14px;
    position: relative;
}

.filter-btn .count-badge {
    display: inline-block;
    background: #e0e0e0;
    color: #666;
    border-radius: 10px;
    padding: 2px 8px;
    font-size: 11px;
    margin-left: 6px;
    font-weight: 700;
}

.filter-btn:hover {
    border-color: #28a745;
    color: #28a745;
    transform: translateY(-2px);
}

.filter-btn:hover .count-badge {
    background: #28a745;
    color: white;
}

.filter-btn.active {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border-color: #28a745;
    color: white;
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
}

.filter-btn.active .count-badge {
    background: rgba(255, 255, 255, 0.3);
    color: white;
}

/* RENTAL CARDS */
.rentals-grid {
    display: grid;
    gap: 20px;
}

.rental-card {
    background: white;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    opacity: 1;
    transform: translateY(0);
}

.rental-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #28a745, #20c997);
}

/* Different colors for different statuses */
.rental-card[data-status="pending"]::before {
    background: linear-gradient(90deg, #6c757d, #5a6268);
}

.rental-card[data-status="ongoing"]::before {
    background: linear-gradient(90deg, #ffc107, #ffb300);
}

.rental-card[data-status="accepted"]::before {
    background: linear-gradient(90deg, #17a2b8, #138496);
}

.rental-card[data-status="completed"]::before,
.rental-card[data-status="returned"]::before {
    background: linear-gradient(90deg, #28a745, #20c997);
}

.rental-card[data-status="cancelled"]::before {
    background: linear-gradient(90deg, #dc3545, #c82333);
}

.rental-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

.rental-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 15px;
}

.rental-id {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 700;
    color: #1a1a1a;
    font-size: 1.1rem;
}

.rental-id i {
    color: #28a745;
}

.status-badge {
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 13px;
    text-transform: capitalize;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.status-badge i {
    font-size: 0.9em;
}

/* STATUS BADGES */
.status-badge.pending {
    background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
    color: #495057;
    border: 2px solid #6c757d;
}

.status-badge.ongoing {
    background: linear-gradient(135deg, #fff3cd 0%, #fef9e7 100%);
    color: #856404;
    border: 2px solid #ffc107;
}

.status-badge.accepted {
    background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
    color: #0c5460;
    border: 2px solid #17a2b8;
}

.status-badge.completed,
.status-badge.returned {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    color: #155724;
    border: 2px solid #28a745;
    animation: completedGlow 2s infinite;
}

@keyframes completedGlow {
    0%, 100% { box-shadow: 0 0 10px rgba(40, 167, 69, 0.3); }
    50% { box-shadow: 0 0 20px rgba(40, 167, 69, 0.6); }
}

.status-badge.cancelled {
    background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
    color: #721c24;
    border: 2px solid #dc3545;
}

.rental-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.detail-label {
    font-size: 13px;
    color: #666;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
}

.detail-label i {
    color: #28a745;
    width: 16px;
}

.detail-value {
    font-size: 15px;
    color: #1a1a1a;
    font-weight: 600;
}

.rental-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 15px;
    border-top: 2px solid #f0f0f0;
    flex-wrap: wrap;
    gap: 15px;
}

.total-amount {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.total-label {
    font-size: 13px;
    color: #666;
    font-weight: 500;
}

.total-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #28a745;
}

.action-buttons {
    display: flex;
    gap: 10px;
}

.btn-action {
    padding: 10px 20px;
    border-radius: 25px;
    border: none;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-view {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    color: white;
    box-shadow: 0 4px 12px rgba(23, 162, 184, 0.3);
}

.btn-view:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(23, 162, 184, 0.4);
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

.btn-action:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.btn-action:disabled:hover {
    transform: none;
}

/* STATUS INFO BOX */
.status-info-box {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    border-left: 4px solid #2196f3;
    padding: 12px 15px;
    border-radius: 8px;
    margin-top: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    color: #1565c0;
}

.status-info-box i {
    color: #2196f3;
    font-size: 16px;
}

.status-info-box.status-locked {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    border-left-color: #28a745;
    color: #155724;
}

.status-info-box.status-locked i {
    color: #28a745;
}

/* NO DATA STATE */
.no-data {
    text-align: center;
    padding: 80px 20px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
}

.no-data i {
    font-size: 80px;
    color: #dee2e6;
    margin-bottom: 20px;
}

.no-data h3 {
    color: #6c757d;
    font-size: 1.3rem;
    margin-bottom: 10px;
}

.no-data p {
    color: #999;
    font-size: 1rem;
}

/* CANCEL MODAL */
.modal-content {
    border-radius: 20px;
    border: none;
}

.modal-header {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    color: white;
    border-radius: 20px 20px 0 0;
    padding: 20px 25px;
}

.modal-header h5 {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
}

.modal-header .btn-close {
    filter: brightness(0) invert(1);
}

.modal-body {
    padding: 30px 25px;
}

.cancel-warning {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.cancel-warning i {
    color: #ffc107;
    margin-right: 10px;
}

.modal-footer {
    padding: 20px 25px;
    border-top: 2px solid #f0f0f0;
}

.btn-modal {
    padding: 10px 24px;
    border-radius: 25px;
    font-weight: 600;
    border: none;
    transition: all 0.3s ease;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-danger {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    color: white;
}

/* RESPONSIVE */
@media (max-width: 991px) {
    .rental-details {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 767px) {
    .page-wrapper {
        padding-top: 100px;
        padding-bottom: 30px;
    }

    .page-title {
        font-size: 1.5rem;
    }

    .rental-card {
        padding: 20px;
    }

    .rental-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .rental-details {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .rental-footer {
        flex-direction: column;
        align-items: flex-start;
    }

    .action-buttons {
        width: 100%;
        flex-direction: column;
    }

    .btn-action {
        width: 100%;
        justify-content: center;
    }

    .filter-tabs {
        gap: 8px;
    }

    .filter-btn {
        padding: 8px 16px;
        font-size: 13px;
    }
}

@media (max-width: 480px) {
    .rental-card {
        padding: 15px;
    }

    .total-value {
        font-size: 1.3rem;
    }
}
</style>
</head>
<body>

<div class="page-wrapper">
    <div class="container-custom">
        <div class="page-header">
            <h2 class="page-title">
                <i class="fa-solid fa-motorcycle"></i>
                My Rentals
            </h2>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php elseif (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php elseif (session()->getFlashdata('info')): ?>
            <div class="alert alert-info">
                <i class="fa-solid fa-circle-info"></i>
                <?= session()->getFlashdata('info') ?>
            </div>
        <?php endif; ?>

        <!-- FILTER TABS with Counts -->
        <div class="filter-tabs">
            <button class="filter-btn active" data-filter="all">
                <i class="fa-solid fa-list"></i> All Rentals
                <span class="count-badge" id="count-all">0</span>
            </button>
            <button class="filter-btn" data-filter="pending">
                <i class="fa-solid fa-hourglass-half"></i> Pending
                <span class="count-badge" id="count-pending">0</span>
            </button>
            <button class="filter-btn" data-filter="ongoing">
                <i class="fa-solid fa-clock"></i> Ongoing
                <span class="count-badge" id="count-ongoing">0</span>
            </button>
            <button class="filter-btn" data-filter="accepted">
                <i class="fa-solid fa-check"></i> Accepted
                <span class="count-badge" id="count-accepted">0</span>
            </button>
            <button class="filter-btn" data-filter="completed">
                <i class="fa-solid fa-flag-checkered"></i> Completed
                <span class="count-badge" id="count-completed">0</span>
            </button>
            <button class="filter-btn" data-filter="returned">
                <i class="fa-solid fa-rotate-left"></i> Returned
                <span class="count-badge" id="count-returned">0</span>
            </button>
            <button class="filter-btn" data-filter="cancelled">
                <i class="fa-solid fa-ban"></i> Cancelled
                <span class="count-badge" id="count-cancelled">0</span>
            </button>
        </div>

        <?php if (!empty($rentals)): ?>
            <div class="rentals-grid">
                <?php foreach ($rentals as $rental): ?>
                    <?php 
                        // Handle empty status - treat as Pending
                        $rentalStatus = !empty($rental->rental_status) ? $rental->rental_status : 'Pending';
                        $status = strtolower($rentalStatus);
                        $canCancel = in_array($status, ['pending', 'ongoing', 'accepted']);
                        $isFinalStatus = in_array($status, ['completed', 'returned', 'cancelled']);
                    ?>
                    <div class="rental-card" data-status="<?= esc($status) ?>">
                        <div class="rental-header">
                            <div class="rental-id">
                                <i class="fa-solid fa-hashtag"></i>
                                Rental ID: <?= esc($rental->rental_id) ?>
                            </div>
                            <span class="status-badge <?= esc($status) ?>">
                                <?php
                                    $statusIcons = [
                                        'pending' => 'fa-hourglass-half',
                                        'ongoing' => 'fa-clock',
                                        'accepted' => 'fa-check',
                                        'completed' => 'fa-flag-checkered',
                                        'returned' => 'fa-rotate-left',
                                        'cancelled' => 'fa-ban'
                                    ];
                                    $icon = $statusIcons[$status] ?? 'fa-circle';
                                ?>
                                <i class="fa-solid <?= $icon ?>"></i>
                                <?= ucfirst(esc($rentalStatus)) ?>
                            </span>
                        </div>

                        <div class="rental-details">
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="fa-solid fa-motorcycle"></i>
                                    Motor ID
                                </div>
                                <div class="detail-value">#<?= esc($rental->motor_id) ?></div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="fa-solid fa-calendar-days"></i>
                                    Rental Date
                                </div>
                                <div class="detail-value"><?= date('M d, Y', strtotime($rental->rental_date)) ?></div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="fa-solid fa-calendar-check"></i>
                                    Return Date
                                </div>
                                <div class="detail-value"><?= date('M d, Y', strtotime($rental->return_date)) ?></div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="fa-solid fa-clock"></i>
                                    Duration
                                </div>
                                <div class="detail-value"><?= esc($rental->rental_days) ?> day(s)</div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="fa-solid fa-layer-group"></i>
                                    Quantity
                                </div>
                                <div class="detail-value"><?= esc($rental->quantity) ?> unit(s)</div>
                            </div>
                        </div>

                        <!-- Status Information Box -->
                        <?php if ($isFinalStatus): ?>
                            <div class="status-info-box status-locked">
                                <i class="fa-solid fa-lock"></i>
                                <span><strong>Status Final:</strong> This rental has been <?= esc($status) ?> and cannot be modified.</span>
                            </div>
                        <?php elseif ($status === 'accepted'): ?>
                            <div class="status-info-box">
                                <i class="fa-solid fa-info-circle"></i>
                                <span>Your rental has been accepted! The owner is preparing your motor. Status will be updated to <strong>Completed</strong> or <strong>Returned</strong> when finished.</span>
                            </div>
                        <?php elseif ($status === 'ongoing'): ?>
                            <div class="status-info-box">
                                <i class="fa-solid fa-spinner"></i>
                                <span>Your rental is in progress. Waiting for owner's acceptance.</span>
                            </div>
                        <?php elseif ($status === 'pending'): ?>
                            <div class="status-info-box">
                                <i class="fa-solid fa-hourglass-half"></i>
                                <span>Your rental request is pending review by the owner.</span>
                            </div>
                        <?php endif; ?>

                        <div class="rental-footer">
                            <div class="total-amount">
                                <div class="total-label">Total Amount</div>
                                <div class="total-value">₱<?= number_format($rental->total_amount, 2) ?></div>
                            </div>

                            <div class="action-buttons">
                                <button class="btn-action btn-view" onclick="viewRentalDetails(<?= $rental->rental_id ?>)">
                                    <i class="fa-solid fa-eye"></i>
                                    View Details
                                </button>
                                
                                <?php if ($canCancel): ?>
                                    <button class="btn-action btn-cancel" onclick="confirmCancel(<?= $rental->rental_id ?>)">
                                        <i class="fa-solid fa-ban"></i>
                                        Cancel
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-data">
                <i class="fa-solid fa-inbox"></i>
                <h3>No Rentals Found</h3>
                <p>You haven't made any rental bookings yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- CANCEL CONFIRMATION MODAL -->
<div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5>
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    Cancel Rental
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="cancel-warning">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <strong>Warning:</strong> This action cannot be undone.
                </div>
                <p>Are you sure you want to cancel Rental ID <strong>#<span id="cancelRentalId"></span></strong>?</p>
                <p class="text-muted mb-0">You may be subject to cancellation fees depending on the rental policy.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal btn-secondary" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark"></i> No, Keep It
                </button>
                <form id="cancelForm" method="post" style="display: inline;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="rental_id" id="cancelFormRentalId">
                    <button type="submit" class="btn-modal btn-danger">
                        <i class="fa-solid fa-check"></i> Yes, Cancel Rental
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>

<script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<script>
// Count rentals by status
function updateCounts() {
    const allCards = document.querySelectorAll('.rental-card');
    const counts = {
        all: allCards.length,
        pending: 0,
        ongoing: 0,
        accepted: 0,
        completed: 0,
        returned: 0,
        cancelled: 0
    };

    allCards.forEach(card => {
        const status = card.getAttribute('data-status');
        if (counts.hasOwnProperty(status)) {
            counts[status]++;
        }
    });

    document.getElementById('count-all').textContent = counts.all;
    document.getElementById('count-pending').textContent = counts.pending;
    document.getElementById('count-ongoing').textContent = counts.ongoing;
    document.getElementById('count-accepted').textContent = counts.accepted;
    document.getElementById('count-completed').textContent = counts.completed;
    document.getElementById('count-returned').textContent = counts.returned;
    document.getElementById('count-cancelled').textContent = counts.cancelled;
}

// Update counts on page load
updateCounts();

// Filter functionality
const filterBtns = document.querySelectorAll('.filter-btn');
const rentalCards = document.querySelectorAll('.rental-card');

filterBtns.forEach(btn => {
    btn.addEventListener('click', function() {
        // Update active button
        filterBtns.forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        const filter = this.getAttribute('data-filter');

        // Filter cards
        rentalCards.forEach(card => {
            const status = card.getAttribute('data-status');
            if (filter === 'all' || status === filter) {
                card.style.display = 'block';
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 10);
            } else {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.display = 'none';
                }, 300);
            }
        });
    });
});

// View rental details
function viewRentalDetails(rentalId) {
    window.location.href = '<?= base_url('tourist/rental-details/') ?>' + rentalId;
}

// Cancel confirmation
function confirmCancel(rentalId) {
    document.getElementById('cancelRentalId').textContent = rentalId;
    document.getElementById('cancelFormRentalId').value = rentalId;
    const cancelForm = document.getElementById('cancelForm');
    cancelForm.action = '<?= base_url('tourist/cancel-rental/') ?>' + rentalId;

    const cancelModal = new bootstrap.Modal(document.getElementById('cancelModal'));
    cancelModal.show();
}

// Auto-hide alerts after 5 seconds
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        alert.style.transition = 'opacity 0.5s ease';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
    });
}, 5000);
</script>
</body>
</html>