<!DOCTYPE html>
<html>
<head>
  <title>Step 1 - Personal Information</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
  <div class="card shadow p-4 mx-auto" style="max-width:600px;">
    <h4 class="mb-3 text-center">Step 1: Personal Information</h4>

    <form method="POST" action="{{ route('step1.post') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" class="form-control" name="fullname" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" name="email" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Contact Number</label>
        <input type="text" class="form-control" name="contact" required>
      </div>
      <button class="btn btn-primary w-100">Next</button>
    </form>
  </div>
</div>

</body>
</html>
