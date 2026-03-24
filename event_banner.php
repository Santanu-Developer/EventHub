<?php
include 'db.php';
require_once 'helpers.php';
require_once 'workflow_helpers.php';
include_once 'header.php';

$proposalId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$proposal = $proposalId > 0 ? fetch_proposal($conn, $proposalId) : null;

if (!$proposal) {
    echo "<div class='alert alert-warning m-4'>Event proposal not found.</div>";
    include_once 'footer.php';
    exit;
}

if (!proposal_is_final_approved($proposal)) {
    echo "<div class='alert alert-warning m-4'>Banner is available only after the event proposal is fully approved.</div>";
    include_once 'footer.php';
    exit;
}

$theme = proposal_banner_theme($proposal);
$copy = proposal_banner_copy($proposal);
$scheduleLine = proposal_banner_schedule($proposal);
$locationLine = proposal_banner_location($proposal);
$audienceLine = proposal_banner_audience($proposal);
$guestLine = proposal_banner_guest_line($proposal);
$departmentLine = trim((string) ($proposal['department'] ?? 'Brainware University'));
$capacityLine = trim((string) ($proposal['capacity'] ?? ''));
$participationLine = trim((string) ($proposal['participation_type'] ?? ''));
$metaTags = array_values(array_filter([
    $departmentLine,
    $capacityLine !== '' ? 'Capacity: ' . $capacityLine : '',
    $participationLine !== '' ? 'Participation: ' . $participationLine : '',
], static fn($item) => trim((string) $item) !== ''));

$displayValue = static function ($value): string {
    $text = trim((string) ($value ?? ''));
    return $text !== '' ? $text : 'Not specified';
};

$currentReviewer = role_label((string) ($proposal['current_reviewer_role'] ?? ''));
if (trim((string) ($proposal['current_reviewer_user'] ?? '')) !== '') {
    $currentReviewer .= ' | ' . trim((string) $proposal['current_reviewer_user']);
}

$detailSections = [
    'Core Event Details' => [
        'Proposal ID' => $proposal['id'],
        'Event Name' => $proposal['name'],
        'Event Type' => $proposal['event_type'],
        'Department' => $proposal['department'],
        'Year' => $proposal['year'],
        'Session' => $proposal['session'],
    ],
    'Schedule And Venue' => [
        'Date' => $proposal['date'],
        'Time' => $proposal['time'],
        'Duration' => $proposal['duration'],
        'Location Type' => $proposal['location_type'],
        'In-campus Type' => $proposal['incampus_type'],
        'Room' => $proposal['room'],
        'Ground' => $proposal['ground'],
        'Off-campus Location' => $proposal['offcampus_location'],
    ],
    'Participation And Eligibility' => [
        'Participation Type' => $proposal['participation_type'],
        'Capacity' => $proposal['capacity'],
        'Participants Per Group' => $proposal['participants'],
        'Eligible Years' => $proposal['eligible_years'],
        'Eligible Courses' => $proposal['eligible_courses'],
        'Eligible Departments' => $proposal['eligible_departments'],
    ],
    'Sponsors And Guests' => [
        'Sponsor Name' => $proposal['sponsor_name'],
        'Sponsor Amount' => $proposal['sponsor_amount'],
        'Guest Name' => $proposal['guest_name'],
        'Guest Amount' => $proposal['guest_amount'],
    ],
    'Workflow Status' => [
        'Approval Status' => $proposal['approval_status'],
        'Current Reviewer' => $currentReviewer,
        'Created By' => $proposal['created_by'],
        'Last Updated By' => $proposal['updated_by'],
        'Proposal Status' => $proposal['status'],
    ],
    'Description' => [
        'Event Description' => $proposal['description'],
    ],
];
?>
<div id="layoutSidenav">
    <?php include_once 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 no-print">
                <div>
                    <h2 class="mb-1">Auto Event Banner</h2>
                    <p class="text-muted mb-0">This banner is generated automatically from the final approved event proposal details.</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="view_proposal.php?id=<?= (int) $proposalId ?>" class="btn btn-outline-secondary">View Proposal</a>
                    <a href="show_proposal_form.php" class="btn btn-outline-dark">Proposal List</a>
                    <button type="button" class="btn btn-primary" onclick="window.print()">Print Banner</button>
                </div>
            </div>

            <style>
                .banner-stage {
                    position: relative;
                    overflow: hidden;
                    border-radius: 28px;
                    padding: 2.2rem;
                    color: #ffffff;
                    background:
                        radial-gradient(circle at 15% 20%, <?= h($theme['glow']) ?> 0, transparent 32%),
                        radial-gradient(circle at 85% 22%, rgba(255,255,255,0.15) 0, transparent 26%),
                        linear-gradient(140deg, <?= h($theme['primary']) ?> 0%, <?= h($theme['secondary']) ?> 100%);
                    box-shadow: 0 30px 70px rgba(15, 23, 42, 0.22);
                }
                .banner-stage::before,
                .banner-stage::after {
                    content: "";
                    position: absolute;
                    border-radius: 999px;
                    background: rgba(255,255,255,0.08);
                    pointer-events: none;
                }
                .banner-stage::before {
                    width: 260px;
                    height: 260px;
                    right: -70px;
                    bottom: -60px;
                }
                .banner-stage::after {
                    width: 180px;
                    height: 180px;
                    left: -40px;
                    top: 36%;
                }
                .banner-grid {
                    position: relative;
                    z-index: 1;
                    display: grid;
                    grid-template-columns: 1.35fr 0.95fr;
                    gap: 1.75rem;
                }
                .banner-badge {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.6rem;
                    padding: 0.6rem 1rem;
                    border-radius: 999px;
                    background: rgba(255,255,255,0.12);
                    border: 1px solid rgba(255,255,255,0.18);
                    font-size: 0.85rem;
                    letter-spacing: 0.12em;
                    text-transform: uppercase;
                }
                .banner-brand {
                    font-size: 0.95rem;
                    letter-spacing: 0.08em;
                    text-transform: uppercase;
                    color: rgba(255,255,255,0.82);
                }
                .banner-eyebrow {
                    font-size: 0.88rem;
                    letter-spacing: 0.18em;
                    text-transform: uppercase;
                    color: <?= h($theme['accent']) ?>;
                    margin-top: 2rem;
                    margin-bottom: 1rem;
                }
                .banner-title {
                    font-size: clamp(2.2rem, 4vw, 4rem);
                    line-height: 1.04;
                    font-weight: 800;
                    margin-bottom: 1rem;
                    max-width: 11ch;
                }
                .banner-tagline {
                    font-size: 1.15rem;
                    color: rgba(255,255,255,0.92);
                    max-width: 48rem;
                    margin-bottom: 1rem;
                }
                .banner-description {
                    font-size: 1rem;
                    line-height: 1.7;
                    color: rgba(255,255,255,0.84);
                    max-width: 42rem;
                    margin-bottom: 1.35rem;
                }
                .banner-tags {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 0.7rem;
                }
                .banner-tag {
                    padding: 0.55rem 0.9rem;
                    border-radius: 999px;
                    background: rgba(15, 23, 42, 0.22);
                    border: 1px solid rgba(255,255,255,0.14);
                    font-size: 0.92rem;
                }
                .banner-panel {
                    display: grid;
                    gap: 1rem;
                    align-content: start;
                }
                .banner-card {
                    background: rgba(7, 18, 38, 0.28);
                    border: 1px solid rgba(255,255,255,0.14);
                    border-radius: 22px;
                    padding: 1.2rem 1.2rem 1.1rem;
                    backdrop-filter: blur(6px);
                }
                .banner-card-label {
                    font-size: 0.8rem;
                    text-transform: uppercase;
                    letter-spacing: 0.14em;
                    color: rgba(255,255,255,0.72);
                    margin-bottom: 0.45rem;
                }
                .banner-card-value {
                    font-size: 1.05rem;
                    line-height: 1.55;
                    font-weight: 600;
                }
                .banner-footer-strip {
                    position: relative;
                    z-index: 1;
                    display: grid;
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 1rem;
                    margin-top: 1.75rem;
                }
                .banner-footer-box {
                    padding: 1rem 1.1rem;
                    border-radius: 18px;
                    background: rgba(255,255,255,0.10);
                    border: 1px solid rgba(255,255,255,0.12);
                }
                .banner-footer-box strong {
                    display: block;
                    margin-bottom: 0.35rem;
                    font-size: 0.82rem;
                    letter-spacing: 0.12em;
                    text-transform: uppercase;
                }
                .banner-detail-grid {
                    display: grid;
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 1rem;
                    margin-top: 1.75rem;
                }
                .banner-detail-card {
                    position: relative;
                    z-index: 1;
                    padding: 1.1rem 1.2rem;
                    border-radius: 20px;
                    background: rgba(255,255,255,0.12);
                    border: 1px solid rgba(255,255,255,0.14);
                    backdrop-filter: blur(4px);
                }
                .banner-detail-card h5 {
                    margin-bottom: 0.9rem;
                    font-size: 1rem;
                    letter-spacing: 0.05em;
                    text-transform: uppercase;
                }
                .banner-detail-list {
                    display: grid;
                    gap: 0.6rem;
                }
                .banner-detail-item {
                    display: grid;
                    grid-template-columns: 0.95fr 1.25fr;
                    gap: 0.8rem;
                    padding-bottom: 0.55rem;
                    border-bottom: 1px solid rgba(255,255,255,0.12);
                }
                .banner-detail-item:last-child {
                    padding-bottom: 0;
                    border-bottom: 0;
                }
                .banner-detail-label {
                    color: rgba(255,255,255,0.74);
                    font-size: 0.9rem;
                }
                .banner-detail-value {
                    font-weight: 600;
                    font-size: 0.95rem;
                    line-height: 1.55;
                }
                @media (max-width: 991.98px) {
                    .banner-grid,
                    .banner-footer-strip,
                    .banner-detail-grid {
                        grid-template-columns: 1fr;
                    }
                    .banner-title {
                        max-width: none;
                    }
                }
                @media (max-width: 575.98px) {
                    .banner-stage {
                        padding: 1.3rem;
                    }
                    .banner-detail-item {
                        grid-template-columns: 1fr;
                        gap: 0.3rem;
                    }
                }
                @media print {
                    .no-print,
                    .page-back-button,
                    .sb-topnav,
                    #layoutSidenav_nav {
                        display: none !important;
                    }
                    #layoutSidenav_content {
                        margin-left: 0 !important;
                    }
                    .container {
                        max-width: 100% !important;
                        width: 100% !important;
                        padding: 0 !important;
                    }
                    .banner-stage {
                        box-shadow: none;
                        border-radius: 0;
                    }
                }
            </style>

            <div class="banner-stage">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 position-relative" style="z-index:1;">
                    <div class="banner-badge"><i class="fas fa-magic"></i> Auto Generated Banner</div>
                    <div class="banner-brand">Brainware University Event Proposal Portal</div>
                </div>

                <div class="banner-grid mt-3">
                    <div>
                        <div class="banner-eyebrow"><?= h($copy['eyebrow']) ?></div>
                        <h1 class="banner-title"><?= h($copy['headline']) ?></h1>
                        <div class="banner-tagline"><?= h($copy['tagline']) ?></div>
                        <div class="banner-description"><?= h($copy['description']) ?></div>

                        <div class="banner-tags">
                            <?php foreach ($metaTags as $tag): ?>
                                <span class="banner-tag"><?= h($tag) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="banner-panel">
                        <div class="banner-card">
                            <div class="banner-card-label">Date And Time</div>
                            <div class="banner-card-value"><?= h($scheduleLine) ?></div>
                        </div>
                        <div class="banner-card">
                            <div class="banner-card-label">Venue</div>
                            <div class="banner-card-value"><?= h($locationLine) ?></div>
                        </div>
                        <div class="banner-card">
                            <div class="banner-card-label">Audience</div>
                            <div class="banner-card-value"><?= h($audienceLine) ?></div>
                        </div>
                    </div>
                </div>

                <div class="banner-footer-strip">
                    <div class="banner-footer-box">
                        <strong>Special Focus</strong>
                        <?= h($guestLine) ?>
                    </div>
                    <div class="banner-footer-box">
                        <strong>Approval Status</strong>
                        Final Approved Event | Proposal ID #<?= h($proposal['id']) ?>
                    </div>
                </div>

                <div class="banner-detail-grid">
                    <?php foreach ($detailSections as $sectionTitle => $fields): ?>
                        <div class="banner-detail-card">
                            <h5><?= h($sectionTitle) ?></h5>
                            <div class="banner-detail-list">
                                <?php foreach ($fields as $fieldLabel => $fieldValue): ?>
                                    <div class="banner-detail-item">
                                        <div class="banner-detail-label"><?= h($fieldLabel) ?></div>
                                        <div class="banner-detail-value"><?= nl2br(h($displayValue($fieldValue))) ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
        <?php include_once 'footer.php'; ?>
    </div>
</div>
