function openDoc(file){
    const viewer = document.getElementById("pdfViewer");
    document.getElementById("pdfFrame").src = file;
    viewer.style.display = "block";
    viewer.scrollIntoView({ behavior: "smooth" });
}

function closeDoc(){
    const viewer = document.getElementById("pdfViewer");
    document.getElementById("pdfFrame").src = "";
    viewer.style.display = "none";
}
 const navLinks = document.querySelectorAll('.navbar .nav-link');
    const currentPage = window.location.pathname.split('/').pop();

    navLinks.forEach(link => {
        const linkPage = link.getAttribute('href');

        if (linkPage === currentPage || 
           (currentPage === '' && linkPage === 'index.html')) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
