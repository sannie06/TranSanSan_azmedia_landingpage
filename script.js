// Sticky Navbar & Active Badge scroll highlighting
const navbar = document.querySelector('.navbar');
const navLinks = document.querySelector('.nav-links');
const mobileMenuBtn = document.querySelector('.mobile-menu-btn');

// Sticky Navbar scroll behavior
window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }

    // Dynamic nav link highlighting based on section scroll
    const sections = document.querySelectorAll('section[id]');
    const scrollPosition = window.scrollY + 120;

    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.offsetHeight;
        const sectionId = section.getAttribute('id');
        
        if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
            document.querySelectorAll('.nav-links a').forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${sectionId}`) {
                    link.classList.add('active');
                }
            });
        }
    });
});

// Mobile Hamburger Menu Drawer Toggle
if (mobileMenuBtn && navLinks) {
    mobileMenuBtn.addEventListener('click', () => {
        navLinks.classList.toggle('active');
        const icon = mobileMenuBtn.querySelector('i');
        if (navLinks.classList.contains('active')) {
            icon.className = 'fas fa-times';
        } else {
            icon.className = 'fas fa-bars';
        }
    });
}

// Smooth scrolling with accurate sticky navbar offsets
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        
        const target = document.querySelector(targetId);
        if (target) {
            // Close mobile menu if active
            if (navLinks && navLinks.classList.contains('active')) {
                navLinks.classList.remove('active');
                const icon = mobileMenuBtn.querySelector('i');
                if (icon) icon.className = 'fas fa-bars';
            }

            window.scrollTo({
                top: target.offsetTop - 85, // Precise offset to clear the sticky navbar
                behavior: 'smooth'
            });
        }
    });
});

// Google Apps Script AJAX Form Submission (Bảo toàn 100% logic gửi email liên hệ)
const contactForm = document.getElementById('contactForm');
if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const btn = document.getElementById('submitBtn');
        const formMessage = document.getElementById('formMessage');
        const originalText = btn.innerHTML;
        
        btn.innerHTML = 'Đang gửi yêu cầu tư vấn... <i class="fas fa-spinner fa-spin"></i>';
        btn.style.opacity = '0.8';
        btn.disabled = true;
        formMessage.style.display = 'none';

        const scriptURL = 'https://script.google.com/macros/s/AKfycbyWL6unhJWmpaJywTMZ91Hv0jodyg9NaRceTlWo3Zz0TqjigaV7mNFnxGCFaxlESMat0g/exec';
        const formData = new FormData(contactForm);

        fetch(scriptURL, { 
            method: 'POST', 
            body: formData,
            mode: 'no-cors' // Bỏ qua lỗi CORS khi chạy offline trên máy sếp
        })
        .then(response => {
            formMessage.style.display = 'block';
            formMessage.style.color = '#15803d'; // Màu xanh lá premium
            formMessage.style.background = '#f0fdf4';
            formMessage.style.border = '1px solid #bbf7d0';
            formMessage.innerText = 'Gửi yêu cầu tư vấn thành công! Chuyên gia AZMedia sẽ liên hệ lại với bạn sớm.';
            contactForm.reset();
        })
        .catch(error => {
            formMessage.style.display = 'block';
            formMessage.style.color = '#b91c1c';
            formMessage.style.background = '#fef2f2';
            formMessage.style.border = '1px solid #fecaca';
            formMessage.innerText = 'Có lỗi mạng xảy ra, vui lòng thử lại sau!';
            console.error('Lỗi gửi form:', error);
        })
        .finally(() => {
            btn.innerHTML = originalText;
            btn.style.opacity = '1';
            btn.disabled = false;
            
            // Tự động ẩn thông báo sau 8 giây
            setTimeout(() => {
                formMessage.style.display = 'none';
            }, 8000);
        });
    });
}

// Lightweight Scroll Reveal Animations
document.addEventListener('DOMContentLoaded', () => {
    // Dynamic text color change for service select element
    const serviceChoice = document.getElementById('service_choice');
    if (serviceChoice) {
        serviceChoice.addEventListener('change', () => {
            if (serviceChoice.value !== "") {
                serviceChoice.style.color = 'var(--text-dark)';
            } else {
                serviceChoice.style.color = 'var(--text-muted)';
            }
        });
    }

    // Tự động thêm class reveal cho các phần tử trên trang
    const revealElements = document.querySelectorAll(
        'section > .container > *, .stat-item, .about-card-premium, .value-card, .camket-item, .expert-card, .service-mini-card, .portfolio-showcase-card, .testimonial-card'
    );
    
    revealElements.forEach((el, index) => {
        el.classList.add('reveal');
        // Delay so le nhẹ nhàng
        if (el.classList.contains('stat-item') || el.classList.contains('about-card-premium') || el.classList.contains('value-card') || el.classList.contains('testimonial-card')) {
            el.style.transitionDelay = `${(index % 3) * 0.08}s`;
        }
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    }, { threshold: 0.06, rootMargin: "0px 0px -40px 0px" });

    setTimeout(() => {
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    }, 150);
});
