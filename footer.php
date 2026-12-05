<!-- Pied de page -->
<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> -->

<footer class="page-footer" style="background-color:transparent">
    <div class="container">
        <div class="row">
            <!-- Section À propos -->
            <div class="col l6 s12">
                <h5 class="white-text">À propos</h5>
                <p class="grey-text text-lighten-4">Invader mapper est un moyen simple de localiser et gérer les invaders pour l'application flashInvaders.</p>
                <a href="https://play.google.com/store/apps/details?id=com.ltu.flashInvader&hl=fr" class="waves-effect waves-light btn orange lighten-1">Télécharger l'application</a>
            </div>

            <!-- Section Suivre le projet -->
            <div class="col l6 s12">
                <h5 class="white-text">Suivre le projet</h5>
                <a href="https://github.com/dbwa/inv_mapper" class="grey-text text-lighten-3">
                    <i class="fa fa-github white-text"></i> Invader Mapper
                </a>
            <br>
            <br>
            <script type='text/javascript' src='https://storage.ko-fi.com/cdn/widget/Widget_2.js'></script><script type='text/javascript'>kofiwidget2.init('Support Me on Ko-fi', '#f45d22', 'I3I6KLTIW');kofiwidget2.draw();</script> 
                <!-- Ici, vous pouvez intégrer votre widget Ko-fi -->
            </div>
            <script src='https://storage.ko-fi.com/cdn/scripts/overlay-widget.js'></script>
            <script>
              kofiWidgetOverlay.draw('invadermapper', {
                'type': 'floating-chat',
                'floating-chat.donateButton.text': 'Support me',
                'floating-chat.donateButton.background-color': '#f45d22',
                'floating-chat.donateButton.text-color': '#fff'
              });
            </script>



        </div>

        <!-- Bas de page avec l'année et le nom du projet -->
        <div class="row">
            <div class="col s12 center-align">
                <p class="grey-text text-lighten-4">v0.4.1 © <script>document.write(new Date().getFullYear());</script> Invader Mapper</p>
                <?php if (!empty($photo_credit)): ?>
                <p style="color:#7c838a;font-size:11px;margin:-8px 0 0">Photo : <a href="https://www.pexels.com/photo/2603464/" target="_blank" rel="noopener" style="color:#7c838a;text-decoration:none">Aleksandar Pasaric</a> / Pexels</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</footer>