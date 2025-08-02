// data-chart.js

document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('genderChart').getContext('2d');
    
    // Data dummy, nantinya bisa diambil dari database
    const dataPenduduk = {
        laki: 1100,
        perempuan: 1050
    };

    const genderChart = new Chart(ctx, {
        type: 'pie', // Tipe chart: pie, bar, line, etc.
        data: {
            labels: ['Laki-laki', 'Perempuan'],
            datasets: [{
                label: 'Jumlah Penduduk',
                data: [dataPenduduk.laki, dataPenduduk.perempuan],
                backgroundColor: [
                    '#6699CC', // Biru Langit (Aksen)
                    '#003366', // Biru Tua (Sekunder)
                ],
                borderColor: '#FFFFFF',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: `Total Penduduk: ${dataPenduduk.laki + dataPenduduk.perempuan}`
                }
            }
        }
    });
});