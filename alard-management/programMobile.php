<?php
// Load JSON data
$jsonData = file_get_contents('program.json');
$programs = json_decode($jsonData, true);

// Check if JSON data is valid - UG
if ($programs && isset($programs['programsug'])) {
    $programListug = $programs['programsug'];
} else {
    echo "Error loading program data!";
    exit;
}

// Check if JSON data is valid - PG
if ($programs && isset($programs['programspg'])) {
    $programListpg = $programs['programspg'];
} else {
    echo "Error loading program data!";
    exit;
}
?>

<section class="mobilePrograms bg-white d-lg-none d-block">
    <div class="container center_tagline bg-white py-4  d-block d-lg-none">
        <div class="row align-items-center admission">
            <div class="col-lg-5">
                <h2 class=" mb-0 display-5 text-purple title">Programs</h2>
                <p class="text-purple">In Business Management</p>
            </div>
        </div>
        <!-- UG -->
        <h2 class=" mb-0 display-5 text-purple title">UnderGraduation</h2>
        <div class="accordion" id="accordion-containerUGMobile">
            <?php foreach ($programListug as $program): ?>
            <div class="accordion-item">
                <h2 class="accordion-header" style="padding:0px" id="heading-<?php echo $program['id']; ?>">
                    <button class="accordion-button <?php echo $program['id'] != 1 ? 'collapsed' : ''; ?>" type="button"
                        data-bs-toggle="collapse" data-bs-target="#collapse-<?php echo $program['id']; ?>"
                        data-bs-parent="#accordion-containerUGMobile"
                        aria-expanded="<?php echo $program['id'] == 1 ? 'true' : 'false'; ?>"
                        aria-controls="collapse-<?php echo $program['id']; ?>">
                        <?php echo htmlspecialchars($program['title']); ?>
                        <span class="brownTriangle"></span>
                    </button>
                </h2>
                <div id="collapse-<?php echo $program['id']; ?>"
                    class="accordion-collapse collapse <?php echo $program['id'] == 1 ? 'show' : ''; ?>"
                    data-bs-parent="#accordion-containerUGMobile"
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
        <!-- PG -->
        <h2 class=" mb-0 display-5 text-purple title">PostGraduation</h2>
        <div class="accordion" id="accordion-containerPGMobile">
            <?php foreach ($programListpg as $program): ?>
            <div class="accordion-item">
                <h2 class="accordion-header" style="padding:0px" id="heading-<?php echo $program['id']; ?>">
                    <button class="accordion-button <?php echo $program['id'] != 1 ? 'collapsed' : ''; ?>" type="button"
                        data-bs-toggle="collapse" data-bs-target="#collapse-<?php echo $program['id']; ?>"
                        data-bs-parent="#accordion-containerPGMobile"
                        aria-expanded="<?php echo $program['id'] == 1 ? 'true' : 'false'; ?>"
                        aria-controls="collapse-<?php echo $program['id']; ?>">
                        <?php echo htmlspecialchars($program['title']); ?>
                        <span class="brownTriangle"></span>
                    </button>
                </h2>
                <div id="collapse-<?php echo $program['id']; ?>"
                    class="accordion-collapse collapse <?php echo $program['id'] == 1 ? 'show' : ''; ?>"
                    data-bs-parent="#accordion-containerPGMobile" aria-labelledby="heading-<?php echo $program['id']; ?>">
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
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    const accordionButtons = document.querySelectorAll('.accordion-button');

    accordionButtons.forEach(button => {
        button.addEventListener('click', function () {
            const target = document.querySelector(this.getAttribute('data-bs-target'));

            // If the target is open, manually close it
            if (target.classList.contains('show')) {
                target.classList.remove('show');
                this.classList.add('collapsed');
                this.setAttribute('aria-expanded', 'false');
            } else {
                // Allow Bootstrap's default behavior to handle opening other items
                accordionButtons.forEach(otherButton => {
                    if (otherButton !== this) {
                        const otherTarget = document.querySelector(otherButton.getAttribute('data-bs-target'));
                        otherTarget?.classList.remove('show');
                        otherButton.classList.add('collapsed');
                        otherButton.setAttribute('aria-expanded', 'false');
                    }
                });
            }
        });
    });
});

</script>