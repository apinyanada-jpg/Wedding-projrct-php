// 1. หา elements ทั้งหมดที่เราจะ "pop-up" (ทำครั้งเดียวตอนโหลด)
// (นี่คือคลาสที่เราเพิ่มใน HTML และ CSS)
const revealElements = document.querySelectorAll('.reveal-on-scroll');

// 2. ฟังก์ชันที่จะทำงาน *ทุกครั้ง* ที่มีการ scroll
function handleScrollEffects() {
    
    // --- PART A: โค้ด Parallax (ของเดิมของคุณ) ---
    // (ตอนนี้เราไม่มี #parallax-img แล้ว โค้ดนี้จะข้ามไปเอง)
    const parallaxImage = document.getElementById('parallax-img');
    if (parallaxImage) {
        let scrollPosition = window.pageYOffset;
        let newPosition = scrollPosition * 0.2; 
        parallaxImage.style.transform = 'translateY(' + newPosition + 'px)';
    }

    // --- PART B: โค้ด "Pop-up on Scroll" (ของใหม่) ---
    // (นี่คือส่วนที่ทำให้เกิด "ป็อปอัพ สามมิติ")
    const windowHeight = window.innerHeight;

    // วนลูปเช็กทีละ element
    for (let i = 0; i < revealElements.length; i++) {
        const element = revealElements[i];
        const elementTop = element.getBoundingClientRect().top;

        // เช็กว่า element โผล่มาในหน้าจอหรือยัง (เช่น โผล่มา 100px จากขอบล่าง)
        if (elementTop < windowHeight - 100) {
            // ถ้าโผล่มาในจอแล้ว -> เพิ่มคลาส "is-visible" (CSS จะสั่งให้มัน "Pop-up" ทันที)
            element.classList.add('is-visible');
        }
        // (เราจะไม่ลบคลาสออกเมื่อเลื่อนกลับ เพื่อให้มันโชว์แค่ครั้งเดียว)
    }
    
    // 🟢 START: โค้ดที่เพิ่ม #1 - ควบคุมการแสดงปุ่ม Scroll to Top 🟢
    const scrollToTopBtn = document.getElementById('scrollToTopBtn');
    if (scrollToTopBtn) {
        // แสดงปุ่มเมื่อเลื่อนลงมามากกว่า 100px
        if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
            scrollToTopBtn.classList.add('show');
        } else {
            scrollToTopBtn.classList.remove('show');
        }
    }
    // 🟢 END: โค้ดที่เพิ่ม #1 🟢
}

// 3. สั่งให้ฟังก์ชันนี้ทำงานทุกครั้งที่ "scroll"
window.addEventListener('scroll', handleScrollEffects);

// 4. สั่งให้ทำงาน 1 ครั้งตอนโหลดเว็บ (เผื่อ element แรกๆ มันอยู่ในจออยู่แล้ว)
handleScrollEffects();


// 🟢 START: โค้ดที่เพิ่ม #2 - การทำงานของปุ่ม Scroll to Top เมื่อคลิก (และโค้ดใหม่สำหรับปุ่มเปลี่ยนหน้า) 🟢
document.addEventListener('DOMContentLoaded', function() {
    const scrollToTopBtn = document.getElementById('scrollToTopBtn');
    
    // ⬇️ โค้ดใหม่ที่เพิ่มเข้ามา: สำหรับปุ่มที่เปลี่ยนหน้าแล้วมี Preloader ⬇️
    const loadPicAndVideoBtn = document.getElementById('load-picandvideo');
    const preloader = document.getElementById('preloader');

    if (loadPicAndVideoBtn && preloader) {
        loadPicAndVideoBtn.addEventListener('click', function(e) {
            e.preventDefault(); // 1. หยุดการเปลี่ยนหน้าทันที
            
            // 2. สั่งให้ Preloader แสดงขึ้นมา (เริ่มหมุน)
            preloader.style.opacity = '1';
            preloader.style.visibility = 'visible';
            
            // 3. หน่วงเวลา 1 วินาที (เพื่อให้เห็นการหมุน) ก่อนเปลี่ยนหน้า
            setTimeout(function() {
                // *** สำคัญ: ต้องใส่ URL ของหน้าที่จะไปต่อที่นี่ ***
                window.location.href = 'picandvideo.html'; 
            }, 1000); // หน่วง 1000 มิลลิวินาที = 1 วินาที
        });
    }
    // ⬆️ โค้ดใหม่ที่เพิ่มเข้ามา ⬆️

    if (scrollToTopBtn) {
        scrollToTopBtn.addEventListener('click', function(e) {
            e.preventDefault(); // ป้องกันการกระโดดขึ้นไปทันที
            window.scrollTo({
                top: 0,
                behavior: 'smooth' // เลื่อนอย่างนุ่มนวล
            });
        });
    }
});
// 🟢 END: โค้ดที่เพิ่ม #2 🟢


//ตรงนี้คือโหลดหน้้าจอเป็นอิโมจิ 
window.addEventListener('load', function() {
    const preloader = document.getElementById('preloader');
    
    // ตั้งเวลาหน่วงเล็กน้อยเพื่อให้ผู้ใช้เห็นแอนิเมชั่นก่อน
    setTimeout(function() {
        if (preloader) {
            preloader.style.opacity = '0'; // ค่อย ๆ จางหายไป
            preloader.style.visibility = 'hidden'; // ซ่อนออกไปจากหน้าจอ
        }
    }, 500); // 500 มิลลิวินาที (ครึ่งวินาที)
});

// ⬇️ [ใหม่] ฟังก์ชัน Scroll-to-Top ⬇️
function setupScrollToTop() {
    const btn = document.getElementById("scrollToTopBtn");
    
    // ⬇️ [สำคัญ] ถ้าหาปุ่มไม่เจอ ให้หยุดทำงาน ⬇️
    if (!btn) return;

    // 1. ควบคุมการแสดงผล/ซ่อนปุ่ม
    function scrollFunction() {
        // ให้แสดงปุ่มเมื่อเลื่อนลงมาเกิน 300px
        if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
            btn.classList.add("show");
        } else {
            btn.classList.remove("show");
        }
    }

    // 2. ฟังก์ชันเลื่อนขึ้นไปข้างบนสุด (แบบนุ่มนวล)
    btn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth' // เลื่อนแบบนุ่มนวล
        });
    });

    // 3. ผูกฟังก์ชันเข้ากับการเลื่อนหน้าจอ
    window.addEventListener('scroll', scrollFunction);
    
    // 4. สั่งให้เช็ก 1 ครั้งตอนเริ่มต้น (เผื่อเปิดมาแล้วอยู่กลางหน้าจอ)
    scrollFunction();
}

// ⬇️ [สำคัญ] สั่งให้ฟังก์ชันนี้ทำงานเมื่อโหลดเสร็จ ⬇️
// (คุณต้องเรียกใช้ setupScrollToTop() ใน window.onload หรือ event listener อื่นๆ ที่คุณใช้อยู่)

window.addEventListener('load', () => {
    // ⬇️ [สำคัญ] ต้องเรียกใช้ฟังก์ชันนี้เพื่อให้ปุ่มทำงาน ⬇️
    setupScrollToTop(); 
    
    // (ถ้ามี setupGalleryPopup() หรือ setupCarousel() เดิมอยู่แล้ว ให้รวมไว้ในนี้)
});


