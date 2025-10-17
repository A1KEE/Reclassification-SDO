<!DOCTYPE html>
<html>
<head>
  <title>Step 2 - Education Screening</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
  <div class="card shadow p-4 mx-auto" style="max-width:600px;">
    <h4 class="mb-3 text-center">Step 2: Educational Background</h4>

    @if (session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('step2.post') }}" enctype="multipart/form-data">
      @csrf
      <div class="mb-3">
        <label class="form-label">Highest Degree Earned</label>
        <select class="form-select" name="degree" required>
          <option value="">Select degree</option>
          <option value="bachelor">Bachelor</option>
          <option value="master">Masteral</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Upload TOR (PDF)</label>
        <input type="file" name="tor" class="form-control" accept=".pdf" required>
      </div>

      <button class="btn btn-primary w-100">Submit & Continue</button>
    </form>
  </div>
</div>

</body>
</html>
