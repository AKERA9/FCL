<?php
include 'sidebardas.php';
?>

<!-- Main Content -->
<div class="main-content" id="main-content">
<form id="designUploadForm" enctype="multipart/form-data">
    <h4 class="mb-3">📤 Upload Design File</h4>

    <!-- File Upload -->
    <div class="mb-3">
        <label for="design_file" class="form-label">Choose File (PDF, JPG, PNG, DWG, STL):</label>
        <input type="file" class="form-control" id="design_file" name="design_file" accept=".pdf,.jpg,.jpeg,.png,.dwg,.stl" required>
    </div>

    <!-- Description -->
    <div class="mb-3">
        <label for="description" class="form-label">📝 File Description:</label>
        <textarea class="form-control" id="description" name="description" rows="3" placeholder="This file is for..." required></textarea>
    </div>

    <!-- Order Type -->
    <div class="mb-3">
        <label for="order_type" class="form-label">📦 Order Type:</label>
        <select class="form-select" id="order_type" name="order_type" required>
            <option value="">Select Order Type</option>
            <option value="2D CAD">2D CAD</option>
            <option value="3D Model">3D Model</option>
            <option value="BIM">BIM</option>
            <option value="Rendering">Rendering</option>
        </select>
    </div>

    <!-- Submit Button -->
    <button type="submit" class="btn btn-primary">Upload Design</button>
</form>

<!-- Result message -->
<div id="uploadResult" class="mt-3"></div>
</div>
<script>
document.getElementById("designUploadForm").addEventListener("submit", function(e) {
    e.preventDefault(); // Page reload ko rokta hai

    let form = document.getElementById("designUploadForm");
    let formData = new FormData(form);

    fetch("upload_design_ajax.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById("uploadResult").innerHTML = `<div class="alert alert-info">${data}</div>`;
        form.reset();
    })
    .catch(error => {
        document.getElementById("uploadResult").innerHTML = `<div class="alert alert-danger">Something went wrong!</div>`;
        console.error("Upload failed:", error);
    });
});
</script>


</body>
</html>
