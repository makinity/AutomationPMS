<!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');
        const sidebarClose = document.getElementById('sidebarClose');
        const mobileSidebarQuery = window.matchMedia('(max-width: 768px)');

        const setSidebarState = (isOpen) => {
            if (!sidebar) {
                return;
            }

            sidebar.classList.toggle('show', isOpen);
            sidebar.setAttribute('aria-hidden', String(!isOpen));
            document.body.classList.toggle('sidebar-open', isOpen);

            if (menuToggle) {
                menuToggle.setAttribute('aria-expanded', String(isOpen));
            }

            if (sidebarBackdrop) {
                sidebarBackdrop.hidden = !isOpen;
            }
        };

        const closeSidebar = () => setSidebarState(false);

        if (menuToggle && sidebar) {
            menuToggle.addEventListener('click', () => {
                setSidebarState(!sidebar.classList.contains('show'));
            });
        }

        if (sidebarClose) {
            sidebarClose.addEventListener('click', closeSidebar);
        }

        if (sidebarBackdrop) {
            sidebarBackdrop.addEventListener('click', closeSidebar);
        }

        if (sidebar) {
            sidebar.querySelectorAll('.nav-link').forEach((link) => {
                link.addEventListener('click', () => {
                    if (mobileSidebarQuery.matches) {
                        closeSidebar();
                    }
                });
            });
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && sidebar && sidebar.classList.contains('show')) {
                closeSidebar();
            }
        });

        const handleSidebarBreakpointChange = (event) => {
            if (!event.matches) {
                sidebar.classList.remove('show');
                sidebar.setAttribute('aria-hidden', 'false');
                document.body.classList.remove('sidebar-open');

                if (menuToggle) {
                    menuToggle.setAttribute('aria-expanded', 'false');
                }

                if (sidebarBackdrop) {
                    sidebarBackdrop.hidden = true;
                }
            } else {
                closeSidebar();
            }
        };

        if (typeof mobileSidebarQuery.addEventListener === 'function') {
            mobileSidebarQuery.addEventListener('change', handleSidebarBreakpointChange);
        } else if (typeof mobileSidebarQuery.addListener === 'function') {
            mobileSidebarQuery.addListener(handleSidebarBreakpointChange);
        }

        if (sidebar) {
            sidebar.setAttribute('aria-hidden', String(mobileSidebarQuery.matches));
        }

        // Profile picture preview functionality
        const profilePictureInput = document.getElementById('profilePictureInput');
        const profilePreviewImg = document.getElementById('profilePreviewImg');
        const profilePlaceholderIcon = document.getElementById('profilePlaceholderIcon');
        const profilePreviewContainer = document.getElementById('profilePreviewContainer');

        if (profilePictureInput) {
            profilePictureInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validate file size (max 2MB)
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Profile picture must be less than 2MB.');
                        this.value = '';
                        return;
                    }
                    // Validate file type
                    if (!file.type.match('image/jpeg') && !file.type.match('image/png') && !file.type.match('image/jpg') && !file.type.match('image/webp')) {
                        alert('Please upload a valid image file (JPEG, PNG, JPG, WEBP).');
                        this.value = '';
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        profilePreviewImg.src = event.target.result;
                        profilePreviewImg.style.display = 'block';
                        profilePlaceholderIcon.style.display = 'none';
                    };
                    reader.readAsDataURL(file);
                } else {
                    profilePreviewImg.style.display = 'none';
                    profilePlaceholderIcon.style.display = 'block';
                }
            });

            // Click on preview container to trigger file upload
            profilePreviewContainer.addEventListener('click', function() {
                profilePictureInput.click();
            });
        }

        // Form submission handler
        const activationForm = document.getElementById('activationForm');
        if (activationForm) {
            activationForm.addEventListener('submit', function(e) {
                e.preventDefault();

                // Get form values
                const fullName = document.getElementById('fullName').value.trim();
                const empId = document.getElementById('empId').value.trim();
                const gmailAddress = document.getElementById('gmailAddress').value.trim();
                const confirmGmail = document.getElementById('confirmGmail').value.trim();
                const password = document.getElementById('password').value;
                const confirmPassword = document.getElementById('confirmPassword').value;
                const profilePicture = profilePictureInput.files[0];

                // Validation
                if (!fullName) {
                    alert('Please enter your full name.');
                    document.getElementById('fullName').focus();
                    return;
                }

                if (!empId) {
                    alert('Please enter your Employee ID.');
                    document.getElementById('empId').focus();
                    return;
                }

                if (!gmailAddress) {
                    alert('Please enter your Gmail address.');
                    document.getElementById('gmailAddress').focus();
                    return;
                }

                if (!confirmGmail) {
                    alert('Please confirm your Gmail address.');
                    document.getElementById('confirmGmail').focus();
                    return;
                }

                if (gmailAddress !== confirmGmail) {
                    alert('Gmail addresses do not match. Please re-enter.');
                    document.getElementById('confirmGmail').focus();
                    return;
                }

                // Validate Gmail domain (optional warning)
                if (!gmailAddress.toLowerCase().endsWith('@gmail.com')) {
                    if (!confirm('Note: This system uses Gmail for official communications. Non-Gmail addresses may not receive activation emails. Continue anyway?')) {
                        document.getElementById('gmailAddress').focus();
                        return;
                    }
                }

                if (!password) {
                    alert('Please create a password.');
                    document.getElementById('password').focus();
                    return;
                }

                if (password.length < 8) {
                    alert('Password must be at least 8 characters long.');
                    document.getElementById('password').focus();
                    return;
                }

                // Password strength check (at least 1 uppercase and 1 number)
                const hasUpperCase = /[A-Z]/.test(password);
                const hasNumber = /[0-9]/.test(password);
                if (!hasUpperCase || !hasNumber) {
                    alert('Password must contain at least 1 uppercase letter and 1 number.');
                    document.getElementById('password').focus();
                    return;
                }

                if (!confirmPassword) {
                    alert('Please confirm your password.');
                    document.getElementById('confirmPassword').focus();
                    return;
                }

                if (password !== confirmPassword) {
                    alert('Passwords do not match. Please re-enter.');
                    document.getElementById('confirmPassword').focus();
                    return;
                }

                // Simulate account activation
                const profileInfo = profilePicture ? `Profile picture: ${profilePicture.name}` : 'No profile picture uploaded';

                // Show success message with activation details
                alert(`✅ Account Activation Successful!\n\nWelcome, ${fullName}!\nEmployee ID: ${empId}\nEmail: ${gmailAddress}\n${profileInfo}\n\n📧 Activation credentials have been sent to ${gmailAddress}.\nYou can now login using your Employee ID/Gmail and password.\n\nPlease check your inbox (and spam folder) for verification.`);

                // Close modal and reset form
                const modal = bootstrap.Modal.getInstance(document.getElementById('activationModal'));
                if (modal) modal.hide();

                // Reset form fields
                activationForm.reset();
                if (profilePreviewImg) profilePreviewImg.style.display = 'none';
                if (profilePlaceholderIcon) profilePlaceholderIcon.style.display = 'block';
                if (profilePictureInput) profilePictureInput.value = '';
            });
        }

        // Update active nav link based on current page
        const currentPath = window.location.pathname;
        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');
            }
        });
    </script>
