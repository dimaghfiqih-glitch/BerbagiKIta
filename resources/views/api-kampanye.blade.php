
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BerbagiKita - Daftar Kampanye</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="fw-bold">BerbagiKita</h2>
    <p class="text-muted">Daftar kampanye donasi melalui REST API</p>

    <div id="loading" class="alert alert-info">
        Mengambil data kampanye...
    </div>

    <div id="kampanye" class="row g-4"></div>
</div>

<script>
async function ambilKampanye() {
    const loading = document.getElementById('loading');
    const container = document.getElementById('kampanye');

    try {
        const response = await fetch('/api/v1/kampanye', {
            headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) {
            throw new Error('Gagal mengambil data kampanye.');
        }

        const hasil = await response.json();

        loading.remove();

        hasil.data.forEach(item => {
            const kolom = document.createElement('div');
            kolom.className = 'col-md-4';

            const card = document.createElement('div');
            card.className = 'card h-100 shadow-sm';

            if (item.gambar) {
                const img = document.createElement('img');
                img.src = item.gambar;
                img.className = 'card-img-top';
                img.style.height = '200px';
                img.style.objectFit = 'cover';
                card.appendChild(img);
            }

            const body = document.createElement('div');
            body.className = 'card-body';

            const judul = document.createElement('h5');
            judul.className = 'card-title';
            judul.textContent = item.judul;

            const deskripsi = document.createElement('p');
            deskripsi.className = 'text-muted';
            deskripsi.textContent = item.deskripsi;

            const target = document.createElement('p');
            target.textContent = 'Target: Rp' +
                Number(item.target_dana).toLocaleString('id-ID');

            const status = document.createElement('span');
            status.className = 'badge bg-success';
            status.textContent = item.status;

            body.append(judul, deskripsi, target, status);
            card.appendChild(body);
            kolom.appendChild(card);
            container.appendChild(kolom);
        });

    } catch (error) {
        loading.className = 'alert alert-danger';
        loading.textContent = error.message;
    }
}

ambilKampanye();
</script>

</body>
</html>
