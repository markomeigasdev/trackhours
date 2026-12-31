<section class="page">
    <h1>Settings</h1>
    <p>Values below are read from the <code>.env</code> file in the project root.</p>
    <dl class="config">
        <div>
            <dt>App name</dt>
            <dd><?= e(isset($appName) ? (string) $appName : '') ?></dd>
        </div>
        <div>
            <dt>App URL</dt>
            <dd><?= e(isset($appUrl) ? (string) $appUrl : '') ?></dd>
        </div>
        <div>
            <dt>Logo</dt>
            <dd><?= e(isset($logoUrl) ? (string) $logoUrl : '') ?></dd>
        </div>
    </dl>
</section>
