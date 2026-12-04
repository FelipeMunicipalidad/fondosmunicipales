<!-- ==========================================
     SECCIÓN HERO / PORTADA
     ========================================== -->
<section id="hero" class="hero-section">
  <div class="container hero-content">
    
    <!-- Logotipo Oficial Fondo MIB -->
    <img src="<?php echo $imagesPath; ?>logo_hero_mib.png" alt="Fondo Municipal Micro Inversión Barrial 2026-2027" class="hero-main-logo">

    <!-- Botones de Acción (Cápsulas) -->
    <div class="hero-cta-group" style="margin-top: 50px;">
      <a href="<?php echo $urlPostulacion; ?>" target="_blank" rel="noopener noreferrer" class="btn-capsule btn-capsule-outline Zilla_Slab-Bold-700">
        Postula aquí con Clave Única
      </a>
      <a href="#kit-postulacion" class="btn-capsule btn-capsule-outline Zilla_Slab-Bold-700">
        Descarga los kits
      </a>
    </div>

    <a href="#que-es" class="scroll-indicator-icon" aria-label="Ir a la siguiente sección">
      <i class="fa-solid fa-chevron-down"></i>
    </a>

    <!-- Banner Destacado Hero -->
    <div class="hero-banner-card">
      <div class="banner-left">
        <span class="banner-line1 Averta-LightItalic-300" style="font-size: 2.5rem; text-transform: uppercase;">EN COMUNIDAD</span>
        <span class="banner-line2 Averta-BoldItalic-700" style="font-size: 2.5rem; text-transform: uppercase;">TRANSFORMAMOS</span>
        <span class="badge-red Averta-BlackItalic-900" style="font-size: 1.8rem; text-transform: uppercase;">NUESTROS BARRIOS</span>
      </div>
      <div class="banner-right">
        <p class="Averta-Italic-400" style="font-size: 1.4rem;">
          Este año, los fondos concursables se renuevan para enfocarse en lo que nos une: la recuperación y hermoseamiento de nuestros espacios públicos. Si quieres mejorar tu plaza, calle o entorno con alguno de los kits del catálogo, ¡postula!
        </p>
      </div>
    </div>

    <!-- Lema Motivacional -->
    <div class="hero-motto">
      <h1 class="Zilla_Slab-Italic" style="font-size: 3rem;">¡El Municipio hace realidad contigo</h1>
      <h1 class="Zilla_Slab-BoldItalic" style="font-size: 3rem;">LA TRANSFORMACIÓN DE NUESTROS BARRIOS!</h1>
    </div>

    <!-- Fila de Video de Presentación -->
    <div class="hero-video-row">
      <div class="hero-video-text">
        <p class="Jost-Regular-400" style="font-size: 2rem; line-height: 2rem;">
          Nuestra comuna florece cuando cuidamos lo que es de todos. <strong class="Jost-Bold-700" style="font-size: 2rem;">Conoce las bases y súmate al cambio.</strong>
        </p>
      </div>
      <div class="hero-video-box" id="heroVideoBox" title="Reproducir video institucional">
        <?php if (!empty($urlVideoThumbnail)): ?>
          <img src="<?php echo $urlVideoThumbnail; ?>" alt="Miniatura video institucional" class="hero-video-thumb">
        <?php endif; ?>
        <div class="video-play-btn">
          <i class="fa-solid fa-play"></i>
        </div>
      </div>
    </div>

    <div class="hero-conoce-mas">
      <span class="Zilla_Slab-SemiBold-600" style="font-size: 2.2rem;">Conoce más</span>
      <a href="#que-es" class="scroll-indicator-icon" aria-label="Conocer más">
        <i class="fa-solid fa-chevron-down"></i>
      </a>
    </div>

  </div>
</section>

<!-- Modal de Video Institucional -->
<div class="video-modal" id="videoModal">
  <div class="video-modal-content">
    <button class="video-close-btn" id="videoCloseBtn" aria-label="Cerrar video">&times;</button>
    <iframe id="videoFrame" width="100%" height="100%" src="" data-src="<?php echo $urlVideo; ?>" title="Video Institucional MIB" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
  </div>
</div>
