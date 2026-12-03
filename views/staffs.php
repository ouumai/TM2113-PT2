<?php
ob_start();
$isEditing = isset($staff);
$staff = $staff ?? [];
$staffs = $staffs ?? [];
$escape = static fn($value) => htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Staffs</h2>
        <p class="text-muted mb-0">Manage and track all staff members</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0"><i class="bi bi-person-badge text-primary me-2"></i><?= $isEditing ? 'Edit Staff Member' : 'Staff Form' ?></h5>
                <small class="text-muted">Fill in the details of a staff member</small>
            </div>
            <div class="col-auto"><span class="badge bg-primary">* Required fields</span></div>
        </div>
        <hr>
        <form action="<?= BASE_URL ?>index.php?url=staffcontroller/<?= $isEditing ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>
            <?php if ($isEditing): ?>
                <input type="hidden" name="original_staff_num" value="<?= $escape($staff['fld_staff_num'] ?? '') ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="staff_num" class="form-label">Staff ID <span class="text-danger">*</span></label>
                    <input type="text" name="staff_num" id="staff_num" class="form-control" placeholder="Enter Staff ID" value="<?= $isEditing ? $escape($staff['fld_staff_num'] ?? '') : '' ?>" required>
                </div>
                <div class="col-md-3">
                    <label for="staff_name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="staff_name" id="staff_name" class="form-control" placeholder="Enter Staff Name" value="<?= $isEditing ? $escape($staff['fld_staff_name'] ?? '') : '' ?>" required>
                </div>
                <div class="col-md-3">
                    <label for="staff_phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                    <input type="text" name="staff_phone" id="staff_phone" class="form-control" placeholder="Enter Phone Number" value="<?= $isEditing ? $escape($staff['fld_staff_phone'] ?? '') : '' ?>" required>
                </div>
                <div class="col-md-3">
                    <label for="staff_email" class="form-label">Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="staff_email" id="staff_email" class="form-control" placeholder="Enter Email Address" value="<?= $isEditing ? $escape($staff['fld_staff_email'] ?? '') : '' ?>" required>
                </div>
            </div>
            <hr class="mt-4 mb-3">
            <button type="submit" name="<?= $isEditing ? 'update' : 'create' ?>" class="btn btn-primary"><i class="bi bi-save me-1"></i><?= $isEditing ? 'Update' : 'Create' ?></button>
            <button type="reset" class="btn btn-secondary"><i class="bi bi-arrow-counterclockwise me-1"></i>Clear</button>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="row align-items-center mb-3">
            <div class="col"><h5 class="mb-0"><i class="bi bi-table text-primary me-2"></i>Staff List</h5><small class="text-muted">View and manage all staff members</small></div>
            <div class="col-auto"><span class="badge bg-success">Total: <?= count($staffs) ?> items</span></div>
        </div>
        <hr>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark"><tr><th>Staff ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php if ($staffs): foreach ($staffs as $row): ?>
                        <tr>
                            <td><?= $escape($row['fld_staff_num'] ?? '') ?></td>
                            <td><?= $escape($row['fld_staff_name'] ?? '') ?></td>
                            <td><?= $escape($row['fld_staff_phone'] ?? '') ?></td>
                            <td><?= $escape($row['fld_staff_email'] ?? '') ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>index.php?url=staffcontroller/edit/<?= rawurlencode((string)$row['fld_staff_num']) ?>" class="btn btn-sm btn-warning" aria-label="Edit staff member"><i class="bi bi-pencil"></i></a>
                                <a href="<?= BASE_URL ?>index.php?url=staffcontroller/delete/<?= rawurlencode((string)$row['fld_staff_num']) ?>" class="btn btn-sm btn-danger" aria-label="Delete staff member" onclick="return confirm('Delete this staff member?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="5" class="text-center">No staff members found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
