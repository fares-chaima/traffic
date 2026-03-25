<?php $__env->startSection('content'); ?>
<div class="pt-3 pb-2 mb-3 border-bottom border-secondary">
    <h1 class="h2 text-primary">Documentation API Traffic Hub</h1>
</div>

<div class="row">
    <div class="col-md-9">
        <section id="auth" class="mb-5">
            <h4 class="text-white border-start border-primary border-4 ps-3 mb-4">Accès API</h4>
            <p>Toutes les routes de l'API Traffic Hub sont désormais publiques pour faciliter l'intégration rapide avec vos plateformes Fleet Management.</p>
            <div class="alert alert-info bg-dark border-info text-white small">
                <i class="fa-solid fa-circle-info me-2 text-info"></i> Aucune clé API (Bearer Token) n'est requise pour le moment.
            </div>
        </section>

        <section id="get-traffic" class="mb-5">
            <h4 class="text-white border-start border-primary border-4 ps-3 mb-4">Récupérer le trafic</h4>
            <p>Renvoie les données de trafic auto-détectées et les incidents signalés manuellement.</p>
            <div class="d-flex align-items-center mb-3">
                <span class="badge bg-success me-2">GET</span>
                <code>/api/v1/traffic</code>
                <span class="badge bg-info ms-3"><i class="fa-solid fa-unlock me-1"></i> Public</span>
            </div>
            
            <h6 class="mt-4 opacity-75">Paramètres optionnels :</h6>
            <table class="table table-dark table-sm mb-4">
                <thead>
                    <tr>
                        <th>Paramètre</th>
                        <th>Type</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>lat</code></td>
                        <td>Float</td>
                        <td>Latitude du centre de recherche.</td>
                    </tr>
                    <tr>
                        <td><code>lng</code></td>
                        <td>Float</td>
                        <td>Longitude du centre de recherche.</td>
                    </tr>
                    <tr>
                        <td><code>radius</code></td>
                        <td>Int</td>
                        <td>Rayon en km (défaut: 10).</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section id="report-incident" class="mb-5">
            <h4 class="text-white border-start border-danger border-4 ps-3 mb-4">Signaler un Incident</h4>
            <p>Permet à une plateforme tierce d'envoyer un incident (accident, travaux, etc.) au Traffic Hub.</p>
            <div class="d-flex align-items-center mb-3">
                <span class="badge bg-danger me-2">POST</span>
                <code>/api/v1/report</code>
                <span class="badge bg-success ms-3"><i class="fa-solid fa-unlock me-1"></i> Public (Pas de clé API requise)</span>
            </div>
            
            <h6 class="mt-4 opacity-75">Format JSON à envoyer :</h6>
            <div class="position-relative">
                <pre id="code-report">{
    "street": "Nom de la rue capturée",
    "type": "Accident",
    "latitude": 36.7525,
    "longitude": 3.0412
}</pre>
                <button class="btn btn-sm btn-outline-primary position-absolute top-0 end-0 m-2" onclick="copyToClipboard('code-report')">
                    <i class="fa-solid fa-copy"></i>
                </button>
            </div>
        </section>

        <section id="realtime" class="mb-5">
            <h4 class="text-white border-start border-primary border-4 ps-3 mb-4">Alertes Temps Réel (WebSockets)</h4>
            <p>Pour recevoir des alertes instantanées sans rafraîchir, vous pouvez vous abonner à notre canal Pusher.</p>
            <div class="position-relative">
                <pre id="code-js">import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

const echo = new Echo({
    broadcaster: 'pusher',
    key: 'VOTRE_PUSHER_KEY',
    cluster: 'mt1',
    forceTLS: true
});

echo.channel('traffic-hub-alerts')
    .listen('.incident.new', (e) => {
        console.log('Nouvel incident détecté :', e.incident);
        alert(`Alerte : ${e.incident.type} détecté !`);
    });</pre>
                <button class="btn btn-sm btn-outline-primary position-absolute top-0 end-0 m-2" onclick="copyToClipboard('code-js')">
                    <i class="fa-solid fa-copy"></i>
                </button>
            </div>
        </section>

        <section id="integration" class="mb-5">
            <h4 class="text-white border-start border-primary border-4 ps-3 mb-4">Intégration Fleet Management</h4>
            <p>Pour intégrer ces données dans votre plateforme Fleet Management, utilisez l'exemple de code PHP suivant :</p>
            <div class="position-relative">
                <pre id="code-php">&lt;?php
$apiKey = "VOTRE_CLE_API";
$url = "<?php echo e(url('/api/traffic-hub/v1/traffic')); ?>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $apiKey",
    "Accept: application/json"
]);

$response = curl_exec($ch);
$data = json_decode($response, true);

if ($data['status'] === 'success') {
    foreach ($data['data']['incidents'] as $incident) {
        echo "Alerte : " . $incident['type'] . " à " . $incident['street'];
    }
}
?&gt;</pre>
                <button class="btn btn-sm btn-outline-primary position-absolute top-0 end-0 m-2" onclick="copyToClipboard('code-php')">
                    <i class="fa-solid fa-copy"></i>
                </button>
            </div>
        </section>

        <script>
            function copyToClipboard(elementId) {
                const text = document.getElementById(elementId).innerText;
                navigator.clipboard.writeText(text).then(() => {
                    alert('Copié dans le presse-papier !');
                });
            }
        </script>
    </div>

    <div class="col-md-3">
        <div class="card position-sticky" style="top: 20px;">
            <div class="card-body">
                <h6 class="text-primary mb-3">Sommaire</h6>
                <nav class="nav flex-column small">
                    <a class="nav-link py-1 px-0" href="#auth">Authentification</a>
                    <a class="nav-link py-1 px-0" href="#get-traffic">Récupérer le trafic</a>
                    <a class="nav-link py-1 px-0" href="#report-incident">Signaler un Incident</a>
                    <a class="nav-link py-1 px-0" href="#realtime">Alertes Temps Réel</a>
                    <a class="nav-link py-1 px-0" href="#integration">Guide d'intégration</a>
                </nav>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.traffic_hub', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\traffic\resources\views/traffic_hub/docs.blade.php ENDPATH**/ ?>