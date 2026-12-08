<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Assignment 1 - Student Details</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container">
      <a class="navbar-brand fw-bold" href="../index.php">Assignments</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link active fw-semibold text-primary" href="index.php">1. Student Details</a></li>
          <li class="nav-item"><a class="nav-link" href="../assignment2/index.html">2. Todo List</a></li>
          <li class="nav-item"><a class="nav-link" href="../assignment3/index.php">3. String Replace</a></li>
          <li class="nav-item"><a class="nav-link" href="../assignment4/index.php">4. Date Days</a></li>
          <li class="nav-item"><a class="nav-link" href="../assignment5/index.php">5. HTML Replace</a></li>
          <li class="nav-item"><a class="nav-link" href="../assignment6/index.php">6. Triplet Sum</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container py-4">
    <h1 class="h3 mb-1">Student Details</h1>
    <p class="text-muted mb-4">Add student records using Ajax, PHP, and MySQL.</p>

    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h2 class="h5 mb-3">Add Student</h2>
        <div id="formAlert" class="alert d-none"></div>

        <form id="studentForm" novalidate>
          <div class="row g-3">
            <div class="col-md-4">
              <label for="name" class="form-label fw-semibold">Student Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="name" name="name" placeholder="Enter student name">
              <div class="text-danger small mt-1" id="err-name"></div>
            </div>

            <div class="col-md-4">
              <label class="form-label fw-semibold d-block">Gender <span class="text-danger">*</span></label>
              <div class="pt-1">
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="gender" id="genderMale" value="Male">
                  <label class="form-check-label" for="genderMale">Male</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="gender" id="genderFemale" value="Female">
                  <label class="form-check-label" for="genderFemale">Female</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="gender" id="genderOther" value="Other">
                  <label class="form-check-label" for="genderOther">Other</label>
                </div>
              </div>
              <div class="text-danger small mt-1" id="err-gender"></div>
            </div>

            <div class="col-md-4">
              <label for="standard" class="form-label fw-semibold">Standard <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="standard" name="standard" placeholder="e.g. 10th / B.Sc">
              <div class="text-danger small mt-1" id="err-standard"></div>
            </div>

            <div class="col-md-4">
              <label for="dob" class="form-label fw-semibold">Date of Birth <span class="text-danger">*</span></label>
              <input type="date" class="form-control" id="dob" name="dob">
              <div class="text-danger small mt-1" id="err-dob"></div>
            </div>

            <div class="col-md-4">
              <label for="age" class="form-label fw-semibold">Age <span class="text-danger">*</span></label>
              <input type="number" class="form-control bg-light" id="age" name="age" readonly placeholder="Auto calculated">
              <div class="text-danger small mt-1" id="err-age"></div>
            </div>

            <div class="col-md-4">
              <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
              <input type="email" class="form-control" id="email" name="email" placeholder="student@example.com">
              <div class="text-danger small mt-1" id="err-email"></div>
            </div>

            <div class="col-md-6">
              <label for="father_name" class="form-label fw-semibold">Father Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="father_name" name="father_name" placeholder="Enter father name">
              <div class="text-danger small mt-1" id="err-father_name"></div>
            </div>

            <div class="col-md-6">
              <label for="father_mobile" class="form-label fw-semibold">Father Mobile <span class="text-danger">*</span></label>
              <input type="tel" class="form-control" id="father_mobile" name="father_mobile" maxlength="10" placeholder="10-digit mobile number">
              <div class="text-danger small mt-1" id="err-father_mobile"></div>
            </div>
          </div>

          <div class="mt-3 d-flex gap-2">
            <button type="submit" id="submitBtn" class="btn btn-primary">Save Student</button>
            <button type="reset" id="resetBtn" class="btn btn-outline-secondary">Clear</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h2 class="h5 mb-0">Students List</h2>
          <button type="button" id="refreshBtn" class="btn btn-outline-secondary btn-sm">Refresh</button>
        </div>

        <div id="tableAlert" class="alert d-none"></div>

        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Standard</th>
                <th>DOB</th>
                <th>Age</th>
                <th>Email</th>
                <th>Father Name</th>
                <th>Father Mobile</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="studentsTableBody">
              <tr>
                <td colspan="10" class="text-center text-muted py-3">Loading...</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const form = document.getElementById('studentForm');
    const dobInput = document.getElementById('dob');
    const ageInput = document.getElementById('age');
    const mobileInput = document.getElementById('father_mobile');
    const formAlert = document.getElementById('formAlert');
    const tableAlert = document.getElementById('tableAlert');
    const tableBody = document.getElementById('studentsTableBody');
    const submitBtn = document.getElementById('submitBtn');
    const resetBtn = document.getElementById('resetBtn');
    const refreshBtn = document.getElementById('refreshBtn');

    dobInput.max = new Date().toISOString().split('T')[0];

    function calculateAge(dobString) {
      if (!dobString) return '';
      const parts = dobString.split('-');
      if (parts.length !== 3) return '';
      const birthDate = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
      const today = new Date();
      if (Number.isNaN(birthDate.getTime()) || birthDate > today) return '';

      let age = today.getFullYear() - birthDate.getFullYear();
      const monthDiff = today.getMonth() - birthDate.getMonth();
      if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
      }
      return age >= 0 ? String(age) : '';
    }

    dobInput.addEventListener('change', () => {
      ageInput.value = calculateAge(dobInput.value);
      clearError('dob');
      clearError('age');
    });

    mobileInput.addEventListener('input', () => {
      mobileInput.value = mobileInput.value.replace(/\D/g, '').slice(0, 10);
      clearError('father_mobile');
    });

    function showAlert(el, msg, type) {
      el.textContent = msg;
      el.className = 'alert alert-' + type;
    }

    function hideAlert(el) {
      el.className = 'alert d-none';
      el.textContent = '';
    }

    function setError(field, msg) {
      const errEl = document.getElementById('err-' + field);
      const inputEl = document.getElementById(field);
      if (errEl) errEl.textContent = msg;
      if (inputEl) inputEl.classList.add('is-invalid');
    }

    function clearError(field) {
      const errEl = document.getElementById('err-' + field);
      const inputEl = document.getElementById(field);
      if (errEl) errEl.textContent = '';
      if (inputEl) inputEl.classList.remove('is-invalid');
    }

    function clearAllErrors() {
      ['name', 'gender', 'standard', 'dob', 'age', 'email', 'father_name', 'father_mobile'].forEach(clearError);
    }

    function validateForm() {
      clearAllErrors();
      let valid = true;

      const name = document.getElementById('name').value.trim();
      const genderEl = document.querySelector('input[name="gender"]:checked');
      const standard = document.getElementById('standard').value.trim();
      const dob = dobInput.value.trim();
      const age = calculateAge(dob);
      ageInput.value = age;
      const email = document.getElementById('email').value.trim();
      const fatherName = document.getElementById('father_name').value.trim();
      const fatherMobile = mobileInput.value.trim();

      if (!name) {
        setError('name', 'Please enter student name.');
        valid = false;
      }
      if (!genderEl) {
        setError('gender', 'Please select gender.');
        valid = false;
      }
      if (!standard) {
        setError('standard', 'Please enter standard.');
        valid = false;
      }
      if (!dob) {
        setError('dob', 'Please select date of birth.');
        setError('age', 'Age is required.');
        valid = false;
      } else if (age === '') {
        setError('dob', 'Date of birth cannot be in the future.');
        setError('age', 'Valid DOB required.');
        valid = false;
      }
      if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        setError('email', 'Please enter a valid email.');
        valid = false;
      }
      if (!fatherName) {
        setError('father_name', 'Please enter father name.');
        valid = false;
      }
      if (!/^\d{10}$/.test(fatherMobile)) {
        setError('father_mobile', 'Enter a 10-digit mobile number.');
        valid = false;
      }

      return valid;
    }

    function escapeHtml(text) {
      const div = document.createElement('div');
      div.textContent = text ?? '';
      return div.innerHTML;
    }

    function renderStudents(students) {
      if (!students || students.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="10" class="text-center text-muted py-3">No students added yet.</td></tr>';
        return;
      }

      tableBody.innerHTML = students.map((s, i) => `
        <tr>
          <td>${i + 1}</td>
          <td>${escapeHtml(s.name)}</td>
          <td>${escapeHtml(s.gender)}</td>
          <td>${escapeHtml(s.standard)}</td>
          <td>${escapeHtml(s.dob)}</td>
          <td>${escapeHtml(String(s.age))}</td>
          <td>${escapeHtml(s.email)}</td>
          <td>${escapeHtml(s.father_name)}</td>
          <td>${escapeHtml(s.father_mobile)}</td>
          <td><button type="button" class="btn btn-danger btn-sm" onclick="deleteStudent(${Number(s.id)})">Delete</button></td>
        </tr>
      `).join('');
    }

    async function loadStudents() {
      hideAlert(tableAlert);
      try {
        const res = await fetch('api.php');
        const data = await res.json();
        if (!res.ok || !data.success) throw new Error(data.message || 'Failed to load students.');
        renderStudents(data.students);
      } catch (err) {
        tableBody.innerHTML = '<tr><td colspan="10" class="text-center text-muted py-3">Could not load students.</td></tr>';
        showAlert(tableAlert, err.message, 'danger');
      }
    }

    async function deleteStudent(id) {
      if (!confirm('Delete this student?')) return;
      try {
        const res = await fetch('api.php?action=delete', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id })
        });
        const data = await res.json();
        if (!res.ok || !data.success) throw new Error(data.message || 'Delete failed.');
        showAlert(tableAlert, data.message, 'success');
        loadStudents();
      } catch (err) {
        showAlert(tableAlert, err.message, 'danger');
      }
    }

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      hideAlert(formAlert);

      if (!validateForm()) {
        showAlert(formAlert, 'Please fix the highlighted errors.', 'danger');
        return;
      }

      const payload = {
        name: document.getElementById('name').value.trim(),
        gender: document.querySelector('input[name="gender"]:checked').value,
        standard: document.getElementById('standard').value.trim(),
        dob: dobInput.value.trim(),
        age: ageInput.value.trim(),
        email: document.getElementById('email').value.trim(),
        father_name: document.getElementById('father_name').value.trim(),
        father_mobile: mobileInput.value.trim()
      };

      submitBtn.disabled = true;
      submitBtn.textContent = 'Saving...';

      try {
        const res = await fetch('api.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        });
        const data = await res.json();

        if (!res.ok || !data.success) {
          if (data.errors) {
            Object.entries(data.errors).forEach(([field, msg]) => setError(field, msg));
          }
          throw new Error(data.message || 'Failed to save student.');
        }

        showAlert(formAlert, data.message, 'success');
        form.reset();
        ageInput.value = '';
        clearAllErrors();
        loadStudents();
      } catch (err) {
        showAlert(formAlert, err.message, 'danger');
      } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Save Student';
      }
    });

    resetBtn.addEventListener('click', () => {
      clearAllErrors();
      hideAlert(formAlert);
      ageInput.value = '';
    });

    refreshBtn.addEventListener('click', loadStudents);
    loadStudents();
  </script>
</body>
</html>
