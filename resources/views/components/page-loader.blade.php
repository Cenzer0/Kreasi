<!-- Page Loader Overlay -->
<div id="page-loader" class="fixed inset-0 z-[9999] bg-white dark:bg-gray-950 flex flex-col items-center justify-center transition-opacity duration-300">
    <div class="relative w-16 h-16">
        <div class="absolute inset-0 rounded-full border-t-4 border-kreasi-500 animate-spin"></div>
    </div>
</div>

<script>
    // Sembunyikan loader setelah halaman sukses dimuat
    window.addEventListener('load', () => {
        const loader = document.getElementById('page-loader');
        if (loader) {
            loader.classList.add('opacity-0');
            setTimeout(() => {
                loader.style.display = 'none';
            }, 300);
        }
    });

    // Tampilkan loader saat memindai klik URL
    document.addEventListener('click', (e) => {
        const link = e.target.closest('a');
        
        // Cek jika valid internal link (bukan link jangkar atau tag HTML target="_blank")
        if (
            link && 
            link.href && 
            !link.href.includes('#') && 
            link.target !== '_blank' && 
            link.hostname === window.location.hostname &&
            !e.ctrlKey && 
            !e.metaKey && 
            !e.shiftKey
        ) {
            e.preventDefault();
            const loader = document.getElementById('page-loader');
            
            if (loader) {
                loader.style.display = 'flex';
                // Hindari bug render sesaat
                loader.getBoundingClientRect(); 
                loader.classList.remove('opacity-0');
            }

            setTimeout(() => {
                window.location.href = link.href;
            }, 250); // Sesuai durasi animasi Tailwind
        }
    });

    // Tampilkan loader saat form di-submit
    document.addEventListener('submit', (e) => {
        const loader = document.getElementById('page-loader');
        if (loader) {
            loader.style.display = 'flex';
            loader.getBoundingClientRect();
            loader.classList.remove('opacity-0');
        }
    });
</script>
