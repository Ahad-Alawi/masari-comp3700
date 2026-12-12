// Show the selected majors in the table.
var details = {
  'Computer Science': ['Technology', '4 years (example)', 'Programming and databases', 'Software developer'],
  'Statistics': ['Science', '4 years (example)', 'Probability and data analysis', 'Data analyst'],
  'Business Administration': ['Business', '4 years (example)', 'Management and marketing', 'Marketing officer'],
  'Civil Engineering': ['Engineering', '4 years (example)', 'Construction and surveying', 'Civil engineer'],
  'Nursing': ['Health', '4 years (example)', 'Patient care and anatomy', 'Nurse'],
  'Education': ['Education', '4 years (example)', 'Teaching and learning', 'Teacher']
};
function showComparison() {
  var a = document.getElementById('majorA').value;
  var b = document.getElementById('majorB').value;
  var body = document.getElementById('compareRows');
  body.innerHTML = '';
  document.getElementById('compareHeadA').textContent = a || 'First major';
  document.getElementById('compareHeadB').textContent = b || 'Second major';
  if (!a || !b || a === b) return;
  var names = ['Field', 'Duration', 'Study content', 'Example careers'];
  names.forEach(function (name, i) {
    var tr = document.createElement('tr');
    [name, details[a][i], details[b][i]].forEach(function (value) {
      var td = document.createElement('td');
      td.textContent = value;
      tr.appendChild(td);
    });
    body.appendChild(tr);
  });
}
document.getElementById('majorA').addEventListener('change', showComparison);
document.getElementById('majorB').addEventListener('change', showComparison);
