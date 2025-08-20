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
<div class="container center_tagline rounded-3  bg-white pt-lg-3 py-4 mt-lg-0 pt-lg-0">
<div class="row align-items-center admission">
    <div class="col-lg-5">
      <h2 class=" mb-0 display-5 text-purple title">Programs</h2>
      <p class="text-purple">In Engineering</p>
    </div>
    <div class="col-lg-7">
      <ul class="row nav nav-tabs nav-justified border-0" id="Specializations" role="tablist">
        <?php 
                $a = ["Undergraduate"];
                $b = ["ug"];
                for($i = 0; $i < count($a); $i++){

                  ?>
        <li class="col-lg-4 col-12 nav-item mb-3" role="presentation">
          <button class="nav-link <?= $i == 0? "active" : "" ;?>" id="<?= $b[$i];?>-tab" data-bs-toggle="tab"
            data-bs-target="#<?= $b[$i];?>" type="button" role="tab" aria-controls="<?= $b[$i];?>"
            aria-selected="<?= $i == 0? "true" : "false" ;?>"><?= $a[$i];?></button>
        </li>
        <?php 
              }
          ?>
      </ul>
    </div>
  </div>
<div class="row pt-4 specialization_01  d-none d-lg-block">
    <div class="tab-content tabmg" id="SpecializationsContent">
        <div class="tab-pane fade show active" id="ug" role="tabpanel" aria-labelledby="ug-tab">
            <div class="row">
                <div class="col-lg-4">
                    <ul class="nav dept_name_scroll d-block nav-tabs nav-justified navinside" id="undergraduate" role="tablist">
                        <?php foreach ($programList as $index => $program): ?>
                            <li class="nav-item navitemstyle mb-3 me-lg-3" role="presentation">
                                <button class="redirectBtn nav-link <?= $index === 0 ? "active" : ""; ?>"
                                        id="ug-<?= $program['id']; ?>-tab" 
                                        data-bs-toggle="tab"
                                        data-bs-target="#ug-<?= $program['id']; ?>" 
                                        type="button" role="tab" 
                                        aria-controls="ug-<?= $program['id']; ?>" 
                                        aria-selected="<?= $index === 0 ? "true" : "false"; ?>">
                                    <?= $program['title']; ?>
                                        <i class="bi bi-arrow-right px-3 arrow"></i>
                                </button>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="col-lg-8 mt-lg-0 mt-5 px-0 px-lg-3">
                    <div class="tab-content p-3 border rounded-3" id="undergraduateContent">
                        <?php foreach ($programList as $index => $program): ?>
                            <div class="tab-pane fade <?= $index === 0 ? "show active" : ""; ?>" 
                                 id="ug-<?= $program['id']; ?>" 
                                 role="tabpanel" 
                                 aria-labelledby="ug-<?= $program['id']; ?>-tab">
                                <div class="accordion" id="accordionExample-<?= $program['id']; ?>">
                                    <?php 
                                    $details = $program['details'];
                                    // Initialize the tabs array
$tabs = ["Overview", "Eligibility", "Duration"];
                                    if ($details['specialization'] !== "NA") {
                                        array_splice($tabs, 2, 0, "Specialization"); // Insert Specialization at the correct position
                                    }
                                    foreach ($tabs as $key => $tab): ?>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="heading-<?= $program['id']; ?>-<?= $key; ?>">
                                                <button class="accordion-button <?= $key === 0 ? '' : 'collapsed'; ?>" 
                                                        type="button"
                                                        data-bs-toggle="collapse" 
                                                        data-bs-target="#collapse-<?= $program['id']; ?>-<?= $key; ?>" 
                                                        aria-expanded="<?= $key === 0 ? "true" : "false"; ?>" 
                                                        aria-controls="collapse-<?= $program['id']; ?>-<?= $key; ?>">
                                                    <?= $tab; ?>
                                                </button>
                                            </h2>
                                            <div id="collapse-<?= $program['id']; ?>-<?= $key; ?>" 
                                                 class="accordion-collapse collapse <?= $key === 0 ? 'show' : ''; ?>" 
                                                 aria-labelledby="heading-<?= $program['id']; ?>-<?= $key; ?>" 
                                                 data-bs-parent="#accordionExample-<?= $program['id']; ?>">
                                                <div class="accordion-body">
                                                    <?= $details[strtolower($tab)]; ?>
                                                   
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    
                                    <a href="" class="btn c_btn py-2 px-3 mt-2" data-bs-toggle="modal"
                                                        data-bs-target="#exampleModal">Enquire Now</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script>
    document.querySelectorAll('.redirectBtn').forEach(button => {
        button.addEventListener('click', function () {
            const targetElement = document.getElementById('undergraduateContent'); // Fix: Use document.getElementById()

            if (targetElement) {
                const offset = 150; // Adjust offset based on viewport width
                const targetPosition = targetElement.getBoundingClientRect().top + window.scrollY - offset;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

</script>
