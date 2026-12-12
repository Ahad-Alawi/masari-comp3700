// Quick JavaScript estimate. The other button submits the form to PHP.
document.getElementById('previewCalc').addEventListener('click', function () {
  var target = Number(document.getElementById('calcTarget').value);
  var weekly = Number(document.getElementById('calcWeekly').value);
  var result = document.getElementById('calculatorResult');
  if (target <= 0 || target > 1000 || weekly <= 0 || weekly > 80) {
    result.textContent = 'Enter valid learning hours and hours per week.';
    return;
  }
  var factor = document.getElementById('calcLevel').value === 'some' ? 0.8 : 1;
  var practice = document.getElementById('calcPractice').checked ? 1.2 : 1;
  result.textContent = 'Estimated weeks: ' + Math.ceil(target * factor * practice / weekly);
});
