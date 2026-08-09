<?php
$page_title = 'Road Maintenance Request Portal';
require_once 'includes/header.php';
?>
<section class="hero">
    <div class="container hero-grid">
        <div>
            <div class="eyebrow">ई-शासन / E-GOVERNANCE SERVICE</div>
            <h1>Report a road problem.<br><span>Track the response.</span></h1>
            <p class="lead">A citizen-focused portal for reporting potholes, damaged roads, blocked drains, unsafe road conditions and other maintenance needs.</p>
            <div class="hero-actions">
                <a class="btn primary" href="submit_request.php">Report a Road Problem</a>
                <a class="btn outline" href="track.php">Track Existing Request</a>
            </div>
            <div class="trust-row">
                <span>✓ Online submission</span>
                <span>✓ Request tracking</span>
                <span>✓ Status transparency</span>
            </div>
        </div>
        <div class="road-card">
            <div class="road-map">
                <span class="pin p1"></span><span class="pin p2"></span><span class="pin p3"></span>
                <div class="road-line"></div>
                <div class="map-label">ROAD ISSUE<br><small>Citizen report location</small></div>
            </div>
            <div class="road-card-body">
                <span class="status-dot"></span>
                <div><strong>Service workflow</strong><p>Submit → Review → Assign → Repair → Resolve</p></div>
            </div>
        </div>
    </div>
</section>

<section class="container section">
    <div class="section-heading">
        <div><span class="eyebrow">HOW IT WORKS</span><h2>Simple for citizens, useful for officials.</h2></div>
    </div>
    <div class="steps">
        <div class="step"><b>01</b><h3>Submit</h3><p>Describe the road problem and provide the affected location.</p></div>
        <div class="step"><b>02</b><h3>Review</h3><p>Authorized staff review the request and assign a priority/status.</p></div>
        <div class="step"><b>03</b><h3>Repair</h3><p>The maintenance team works on the reported issue.</p></div>
        <div class="step"><b>04</b><h3>Resolve</h3><p>Citizens can see the latest status and resolution note.</p></div>
    </div>
</section>

<section class="stats-strip">
    <div class="container stats">
        <div><strong>24/7</strong><span>Request submission</span></div>
        <div><strong>6</strong><span>Workflow statuses</span></div>
        <div><strong>1</strong><span>Central tracking code</span></div>
        <div><strong>100%</strong><span>Digital records</span></div>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>
