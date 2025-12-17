const prevBtns = document.querySelectorAll(".btn.prev");
const nextBtns = document.querySelectorAll(".btn.next");
const formSteps = document.querySelectorAll(".form-step");
const progress = document.getElementById("progress");
const progressSteps = document.querySelectorAll(".progress-step");

let formStepIndex = 0;

nextBtns.forEach((btn) => {
  btn.addEventListener("click", () => {
    const currentForm = formSteps[formStepIndex];
    const inputs = currentForm.querySelectorAll("input[required], textarea[required]");
    let valid = true;
    inputs.forEach((input) => {
      if (!input.value.trim()) {
        input.classList.add("invalid");
        valid = false;
      } else {
        input.classList.remove("invalid");
      }
    });
    if (valid) {
      formStepIndex++;
      updateFormSteps();
      updateProgressBar();
    }
  });
});

prevBtns.forEach((btn) => {
  btn.addEventListener("click", () => {
    formStepIndex--;
    updateFormSteps();
    updateProgressBar();
  });
});

function updateFormSteps() {
  formSteps.forEach((formStep) => formStep.classList.remove("active"));
  formSteps[formStepIndex].classList.add("active");
}

function updateProgressBar() {
  progressSteps.forEach((step, idx) => {
    if (idx <= formStepIndex) {
      step.classList.add("active");
    } else {
      step.classList.remove("active");
    }
  });
  const activeSteps = document.querySelectorAll(".progress-step.active");
  progress.style.width = ((activeSteps.length - 1) / (progressSteps.length - 1)) * 100 + "%";
}
