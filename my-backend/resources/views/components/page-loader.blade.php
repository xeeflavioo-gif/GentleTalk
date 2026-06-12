<div id="page-loader" class="page-loader">
  <div class="dot dot-1"></div>
  <div class="dot dot-2"></div>
  <div class="dot dot-3"></div>
  <div class="dot dot-4"></div>
  <div class="dot dot-5"></div>
  <div class="dot dot-6"></div>
  <div class="dot dot-7"></div>
  <div class="ring ring-1"></div>
  <div class="ring ring-2"></div>

  <svg class="waves" viewBox="0 0 1440 220" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
    <path d="M0,120 C200,60 400,160 600,110 C800,60 1000,150 1200,100 C1320,72 1400,90 1440,80 L1440,220 L0,220 Z" fill="rgba(210,225,245,0.5)"/>
    <path d="M0,155 C180,100 360,180 560,145 C760,110 940,175 1120,140 C1280,112 1380,130 1440,120 L1440,220 L0,220 Z" fill="rgba(210,225,245,0.35)"/>
  </svg>

  <div class="center">
    <div class="bubble-wrap">
      <img src="{{ asset('images/gtlogo.png') }}" alt="Gentle Talk" class="loader-logo" />
    </div>

    <div class="title">
      <span class="dark">Gentle </span><span class="blue">Talk</span>
    </div>
    <div class="subtitle">S y s t e m</div>

    <div class="progress-track">
      <div class="progress-fill"></div>
    </div>
    <div class="loading-text">Loading your experience...</div>
  </div>
</div>

<style>
  .page-loader {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    width: 100vw;
    height: 100vh;
    z-index: 99999;
    background: #f4f7fd;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    opacity: 1;
    transition: opacity 0.35s ease, visibility 0.35s ease;
  }
  .page-loader.hidden {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
  }

  .page-loader .dot {
    position: absolute;
    border-radius: 50%;
    background: #b0c8e8;
    opacity: 0.6;
  }
  .page-loader .dot-1  { width: 8px;  height: 8px;  top: 18%; left: 38%; background: #5b8fcf; opacity: 0.7; }
  .page-loader .dot-2  { width: 6px;  height: 6px;  top: 16%; left: 50%; background: #9ab4d4; opacity: 0.5; }
  .page-loader .dot-3  { width: 10px; height: 10px; top: 22%; right: 34%; background: #7a9ec8; opacity: 0.55; }
  .page-loader .dot-4  { width: 6px;  height: 6px;  top: 28%; left: 32%; background: #b0c8e8; }
  .page-loader .dot-5  { width: 5px;  height: 5px;  top: 26%; right: 30%; background: #8ab0d8; opacity: 0.5; }
  .page-loader .dot-6  { width: 7px;  height: 7px;  top: 36%; left: 28%; background: #9ab8d8; opacity: 0.45; }
  .page-loader .dot-7  { width: 5px;  height: 5px;  top: 14%; right: 28%; background: #6a94c4; opacity: 0.6; }
  .page-loader .ring {
    position: absolute;
    border-radius: 50%;
    border: 2px solid #a0bcd8;
    opacity: 0.5;
  }
  .page-loader .ring-1 { width: 10px; height: 10px; top: 32%; left: 30%; }
  .page-loader .ring-2 { width: 8px;  height: 8px;  top: 20%; right: 33%; opacity: 0.4; }

  .page-loader .waves {
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100vw;
    height: 220px;
    pointer-events: none;
    display: block;
  }

  .page-loader .center {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    z-index: 1;
  }

  .page-loader .bubble-wrap {
    position: relative;
    width: 200px;
    height: 200px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .page-loader .bubble {
    width: 110px;
    height: 100px;
    background: linear-gradient(145deg, #5b9fe8, #3a7bd5);
    border-radius: 28px 28px 28px 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 12px 36px rgba(58,123,213,0.35);
    position: relative;
  }

  .page-loader .bubble::after {
    content: '';
    position: absolute;
    bottom: -14px;
    left: 18px;
    width: 0; height: 0;
    border-left: 14px solid transparent;
    border-right: 6px solid transparent;
    border-top: 16px solid #3a7bd5;
  }

  .page-loader .loader-logo {
    width: 180px;
    height: 180px;
    object-fit: contain;
    filter: drop-shadow(0 8px 28px rgba(58,123,213,0.18));
  }

  @media (max-width: 640px) {
    .page-loader .bubble-wrap { width: 150px; height: 150px; }
    .page-loader .loader-logo { width: 140px; height: 140px; }
    .page-loader .title { font-size: 28px; }
  }

  .page-loader .title {
    font-size: 38px;
    font-weight: 800;
    letter-spacing: -0.5px;
    margin-bottom: 4px;
  }
  .page-loader .title .dark  { color: #1e2d5a; }
  .page-loader .title .blue  { color: #3a7bd5; }

  .page-loader .subtitle {
    font-size: 16px;
    font-weight: 600;
    color: #8fa8c8;
    letter-spacing: 3px;
    margin-bottom: 40px;
  }

  .page-loader .progress-track {
    width: 280px;
    height: 6px;
    background: #dce8f5;
    border-radius: 3px;
    overflow: hidden;
    margin-bottom: 16px;
  }
  .page-loader .progress-fill {
    height: 100%;
    width: 0%;
    background: linear-gradient(90deg, #4a90e2, #2f6dc4);
    border-radius: 3px;
    animation: load 3.5s cubic-bezier(0.4,0,0.2,1) forwards;
  }
  @keyframes load {
    0%   { width: 0%; }
    15%  { width: 12%; }
    35%  { width: 30%; }
    55%  { width: 52%; }
    75%  { width: 70%; }
    88%  { width: 82%; }
    100% { width: 88%; }
  }

  .page-loader .loading-text {
    font-size: 14px;
    color: #a0b4cc;
    font-weight: 400;
    letter-spacing: 0.2px;
  }
</style>

<script>
(function() {
  const loader = document.getElementById('page-loader');
  if (!loader) return;

  const setBodyOverflow = (value) => {
    document.documentElement.style.overflow = value;
    document.body.style.overflow = value;
  };

  const hideLoader = () => {
    loader.classList.add('hidden');
    setBodyOverflow('');
  };

  const showLoader = () => {
    loader.classList.remove('hidden');
    setBodyOverflow('hidden');
  };

  window.addEventListener('load', function() {
    setTimeout(hideLoader, 120);
  });

  window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
      setTimeout(hideLoader, 80);
    }
  });

  window.addEventListener('beforeunload', function() {
    showLoader();
  });

  function isInternalLink(anchor) {
    if (!anchor || !anchor.href) return false;
    if (anchor.target && anchor.target !== '_self') return false;
    if (anchor.hasAttribute('download')) return false;
    if (anchor.href.indexOf('mailto:') === 0 || anchor.href.indexOf('tel:') === 0) return false;
    return anchor.origin === location.origin;
  }

  document.addEventListener('click', function(event) {
    const anchor = event.target.closest('a');
    if (!anchor || !isInternalLink(anchor)) return;
    if (anchor.classList.contains('nav-link')) return;
    const rawHref = anchor.getAttribute('href') || '';
    if (rawHref.startsWith('#')) return;
    const href = anchor.href;
    if (!href || href === location.href) return;
    event.preventDefault();
    showLoader();
    setTimeout(function() {
      window.location.href = href;
    }, 60);
  });

  document.addEventListener('submit', function(event) {
    if (!event.defaultPrevented) {
      showLoader();
    }
  });
})();
</script>
