document.addEventListener('DOMContentLoaded', function() {
    // tampilan perkiraan beban
    const weightInputIndex = document.getElementById('weight');
    const repsInputIndex = document.getElementById('reps');
    const volumeDisplayIndex = document.getElementById('volume_set_display');
    
    if (weightInputIndex && repsInputIndex && volumeDisplayIndex) {
        
        function calculateVolume() {
            // Menggunakan parseFloat untuk Beban (kg)
            const weight = parseFloat(weightInputIndex.value) || 0;
            const reps = parseInt(repsInputIndex.value) || 0;
            
            // Hitung Volume: Beban * Repetisi
            const volume = weight * reps;
            
            // Tampilkan hasil dengan format angka
            volumeDisplayIndex.textContent = volume.toLocaleString('id-ID') + ' kg';
        }
        
        // Pasang event listener
        weightInputIndex.addEventListener('input', calculateVolume);
        repsInputIndex.addEventListener('input', calculateVolume);
        
        // Hitung volume saat halaman dimuat
        calculateVolume(); 
    }
});