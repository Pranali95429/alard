<?php
// Load JSON data
$jsonData = file_get_contents('program.json');
$programs = json_decode($jsonData, true);

// Check if JSON data is valid
if ($programs && isset($programs['programs'])) {
    $programList = $programs['programs'];
} else {
    echo "Error loading program data!";
    exit;
}
?>

<section class="mobilePrograms bg-white  d-lg-none d-block">
    <div class="accordion" id="accordion-containerPGMobile">
        <?php foreach ($programList as $program): ?>
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading-<?php echo $program['id']; ?>">
                    <button class="accordion-button <?php echo $program['id'] != 1 ? 'collapsed' : ''; ?>" 
                            type="button" 
                            data-bs-toggle="collapse" 
                            data-bs-target="#collapse-<?php echo $program['id']; ?>" 
                            data-bs-parent="#accordion-containerPGMobile" 
                            aria-expanded="<?php echo $program['id'] == 1 ? 'true' : 'false'; ?>" 
                            aria-controls="collapse-<?php echo $program['id']; ?>">
                        <?php echo htmlspecialchars($program['title']); ?>
                        <span class="brownTriangle"></span>
                    </button>
                </h2>
                <div id="collapse-<?php echo $program['id']; ?>" 
                     class="accordion-collapse collapse <?php echo $program['id'] == 1 ? 'show' : ''; ?>" 
                     data-bs-parent="#accordion-containerPGMobile" 
                     aria-labelledby="heading-<?php echo $program['id']; ?>">
                    <div class="accordion-body">
                        <!-- Overview -->
                        <h3>Overview</h3>
                        <div><?php echo $program['details']['overview']; ?></div>

                        <!-- Eligibility -->
                        <h3>Eligibility</h3>
                        <div><?php echo $program['details']['eligibility']; ?></div>

                        <!-- Specialization -->
                        <h3>Specialization</h3>
                        <div><?php echo $program['details']['specialization']; ?></div>

                        <!-- Duration -->
                        <h3>Duration</h3>
                        <div><?php echo $program['details']['duration']; ?></div>
                        <a href="" class="btn c_btn py-2 px-3 mt-2" data-bs-toggle="modal"
                                                        data-bs-target="#exampleModal">Enquire Now</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
