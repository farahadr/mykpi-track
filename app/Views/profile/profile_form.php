<style>
    /* Adjust how high you want the Security & Login card to move up */
    .security-login-row {
        margin-top: 2rem; 
    }

    /* On smaller screens, keep normal spacing to avoid overlap */
    @media (max-width: 991.98px) {
        .security-login-row {
            margin-top: 1.5rem; /* same as mt-4 */
        }
    }
</style>

<form action="/profile/save" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    
    <div class="row">
        <div class="col-lg-8">
            
            <?php if ($role == 'lecturer'): ?>
                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Personal Information</h5>
                    </div>
                    <div class="card-body">

                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                        <?php endif; ?>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="faculty" class="form-label">Faculty</label>
                                <input type="text" class="form-control" id="faculty" name="faculty" value="<?= esc($user['faculty'] ?? '') ?>" readonly disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="department" class="form-label">Department</label>
                                <input type="text" class="form-control" id="department" name="department" value="<?= esc($user['department'] ?? '') ?>" readonly disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="ic_passport" class="form-label">IC / Passport No.</label>
                                <input type="text" class="form-control" id="ic_passport" name="ic_passport" placeholder="900101-14-1234" value="<?= esc($profile['ic_passport'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Gender</label>
                                <select class="form-select" name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="Male" <?= ($profile['gender'] ?? '') == 'Male' ? 'selected' : '' ?>>Male</option>
                                    <option value="Female" <?= ($profile['gender'] ?? '') == 'Female' ? 'selected' : '' ?>>Female</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="date_of_birth" class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" placeholder="YYYY-MM-DD" value="<?= esc($profile['date_of_birth'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="phone_mobile" class="form-label">Mobile Phone No.</label>
                                <input type="text" class="form-control" id="phone_mobile" name="phone_mobile" placeholder="012-3456789" value="<?= esc($profile['phone_mobile'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Mailing Address</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="address_line1" class="form-label">Address Line 1</label>
                                <input type="text" class="form-control" id="address_line1" name="address_line1" placeholder="No. 12, Jalan Bunga" value="<?= esc($profile['address_line1'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label for="address_line2" class="form-label">Address Line 2</label>
                                <input type="text" class="form-control" id="address_line2" name="address_line2" placeholder="Taman Maju" value="<?= esc($profile['address_line2'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="city" class="form-label">City</label>
                                <input type="text" class="form-control" id="city" name="city" placeholder="Kuala Lumpur" value="<?= esc($profile['city'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="postcode" class="form-label">Postcode</label>
                                <input type="text" class="form-control" id="postcode" name="postcode" placeholder="43000" value="<?= esc($profile['postcode'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="state" class="form-label">State</label>
                                <input type="text" class="form-control" id="state" name="state" placeholder="Perak" value="<?= esc($profile['state'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="country" class="form-label">Country</label>
                                <input type="text" class="form-control" id="country" name="country" placeholder="Malaysia" value="<?= esc($profile['country'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            <?php if ($role != 'lecturer'): ?>
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success mb-4"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger mb-4"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-warning text-dark bg-opacity-10">
                    <h5 class="mb-0"><i class="bi bi-shield-lock-fill"></i> Security & Login</h5>
                </div>
                <div class="card-body">
                    
                    <?php if (session()->getFlashdata('success_pw')): ?>
                        <div class="alert alert-success"><?= session()->getFlashdata('success_pw') ?></div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('error_pw')): ?>
                        <div class="alert alert-danger"><?= session()->getFlashdata('error_pw') ?></div>
                    <?php endif; ?>

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Enter current password">
                        </div>
                        <div class="col-md-6">
                            <label for="new_password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" placeholder="New password (min 8 chars)">
                            <div class="form-text">Must be at least 8 characters long.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Repeat new password">
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-warning" formaction="/profile/change-password">
                        <i class="bi bi-key-fill"></i> Change Password
                    </button>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center">
                    <div class="position-relative d-inline-block mb-3">
                        <?php 
                        $imgSrc = ($profile['profile_image_path'] && file_exists(FCPATH . $profile['profile_image_path'])) 
                            ? base_url($profile['profile_image_path']) 
                            : 'https://ui-avatars.com/api/?name='.urlencode($user['name']).'&background=random'; 
                        ?>
                        <img src="<?= $imgSrc ?>" class="rounded-circle img-thumbnail" alt="Profile" style="width: 150px; height: 150px; object-fit: cover;">
                        
                        <label for="profile_image" class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2" style="cursor: pointer;">
                            <i class="bi bi-camera-fill"></i>
                        </label>
                        <input type="file" class="d-none" id="profile_image" name="profile_image" accept="image/*" onchange="previewImage(event)">
                    </div>
                    
                    <h5 class="mb-1"><?= esc($user['name']) ?></h5>
                    <p class="text-muted mb-3"><?= esc($user['staff_id']) ?></p>

                        <div class="text-start mt-4">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Ahmad Bin Ali" value="<?= esc($user['name']) ?>" readonly disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" name="email" placeholder="name@university.edu.my" value="<?= esc($user['email']) ?>" readonly disabled>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-theme-primary">Save Changes</button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</form>

<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.querySelector('img.rounded-circle');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>