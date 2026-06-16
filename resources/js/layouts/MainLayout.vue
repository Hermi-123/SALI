<template>
  <div>
    <header>
      <div class="head-top">
        <div class="l-wrap">
          <div class="head-left">
            <div class="item">
              <em class="iconfont icon-whatsapp"></em>
              <a href="https://api.whatsapp.com/send?phone=251963630911" target="_blank" id="T8">0963630911</a>
            </div>
            <div class="item">
              <em class="iconfont icon-email"></em>
              <a href="mailto:abeladane65@gmail.com" id="T9" rel="nofollow">abeladane65@gmail.com</a>
            </div>
          </div>
          <div class="head-right">
            <div class="head-lang">
              <div class="lang">
                <div title="language" class="lang-icon" @click="toggleLang">
                  <img
                    :src="currentFlag"
                    width="22"
                    height="14"
                    loading="lazy"
                    style="border-radius: 2px; margin-right: 6px; vertical-align: middle;"
                    :alt="currentLocale === 'en' ? 'English' : 'አማርኛ'"
                  />
                  <span>{{ $t('language_switcher_label') }}</span>
                </div>
                <div class="lang-drop" :class="{ active: isLangOpen }">
                  <ul class="lang-wrap">
                    <li v-for="lang in languages" :key="lang.code" :class="{ 'lang-active': currentLocale === lang.code }">
                      <a href="javascript:void(0);" @click="switchLang(lang.code)">
                        <img
                          :src="langFlag(lang.code)"
                          width="20"
                          height="14"
                          loading="lazy"
                          style="border-radius: 2px; margin-right: 6px; vertical-align: middle;"
                          :alt="lang.label"
                        />
                        {{ lang.label }}
                      </a>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="head-info">
        <div class="l-wrap">
          <div class="head-logo">
            <router-link to="/" title="Zhejiang SALI Abrasive Technology Co.,Ltd">
              <img src="https://www.sali-group.com/uploads/27152/logo.png" fetchpriority="high" alt="Zhejiang SALI Abrasive Technology Co.,Ltd" />
            </router-link>
          </div>
          <div class="head-nav" :class="{ active: isMobileMenuOpen }">
            <ul class="nav-ul">
              <li id="lihome">
                <router-link to="/" exact-active-class="inmenu_1">{{ $t('nav_home') }}</router-link>
              </li>
              <li id="liproducts">
                <router-link to="/products" active-class="inmenu_1">{{ $t('nav_products') }}</router-link>
              </li>
              <li id="liabout-us">
                <router-link to="/about-us" active-class="inmenu_1">{{ $t('nav_about') }}</router-link>
              </li>
              <li id="licontact-us">
                <router-link to="/contact-us" active-class="inmenu_1">{{ $t('nav_contact') }}</router-link>
              </li>
            </ul>
          </div>
          <div class="m-menu" :class="{ active: isMobileMenuOpen }" @click="toggleMobileMenu">
            <span></span><span></span><span></span>
          </div>
        </div>
      </div>
    </header>

    <main>
      <router-view></router-view>
    </main>

    <footer>
      <div class="foot-main">
        <div class="l-wrap">
          <div class="foot-item foot-info">
            <router-link to="/" class="foot-logo" title="Zhejiang SALI Abrasive Technology Co.,Ltd">
              <img src="https://www.sali-group.com/uploads/27152/logo1.png" width="120" height="60" loading="lazy" alt="Zhejiang SALI Abrasive Technology Co.,Ltd" />
            </router-link>
            <div class="foot-share">
              <ul>
                <li>
                  <a href="https://www.facebook.com/AbrasiveSALI" class="social-item fb" rel="nofollow" target="_blank" title="facebook">
                    <i class="iconfont icon-facebook"></i>
                  </a>
                </li>
                <li>
                  <a href="https://t.me/sali_tools" class="social-item tg" rel="nofollow" target="_blank" title="telegram">
                    <i class="iconfont icon-telegram"></i>
                  </a>
                </li>
                <li>
                  <a href="https://www.tiktok.com/@sali_tools" class="social-item tk" rel="nofollow" target="_blank" title="tiktok">
                    <i class="iconfont icon-tiktok"></i>
                  </a>
                </li>
              </ul>
            </div>
          </div>
          <div class="foot-item foot-contact">
            <h6 class="foot-title">{{ $t('footer_contact') }}</h6>
            <div class="foot-link">
              <div class="adress">Piasa</div>
              <div class="phone"><a href="tel:+251963630911">0963630911</a></div>
              <div class="email"><a href="mailto:abeladane65@gmail.com">abeladane65@gmail.com</a></div>
            </div>
          </div>
        </div>
      </div>
      <div class="foot-bot">
        <div class="l-wrap">
          <p class="copyright">{{ $t('footer_copyright') }}</p>
        </div>
      </div>
      <div class="rfixed">
        <div class="gotop" @click="scrollToTop"><em class="iconfont icon-arrow-down"></em></div>
      </div>
      <div class="bottom-btn">
        <div class="btn-item">
          <a href="https://api.whatsapp.com/send?phone=251914199364" id="M8" rel="nofollow" target="_blank">
            <em class="iconfont icon-whatsapp1"></em>
            <p>whatsapp</p>
          </a>
        </div>
        <div class="btn-item">
          <a href="tel:+251914199364" id="M7" rel="nofollow" target="_blank">
            <em class="iconfont icon-phone"></em>
            <p>{{ $t('contact_call') }}</p>
          </a>
        </div>
        <div class="btn-item gotop" @click="scrollToTop">
          <div><em class="iconfont icon-arrow-down"></em></div>
        </div>
        <div class="btn-item">
          <a href="mailto:abeladane65@gmail.com" id="M9" rel="nofollow">
            <em class="iconfont icon-email1"></em>
            <p>E-mail</p>
          </a>
        </div>
        <div class="btn-item inquiry">
          <router-link to="/contact-us">
            <em class="iconfont icon-message"></em>
            <p>{{ $t('nav_contact') }}</p>
          </router-link>
        </div>
      </div>
    </footer>
  </div>
</template>

<script>
import { i18n } from '../i18n';

export default {
  name: 'MainLayout',
  data() {
    return {
      isMobileMenuOpen: false,
      isLangOpen: false,
    };
  },
  computed: {
    currentLocale() {
      return i18n.locale;
    },
    currentFlag() {
      return this.langFlag(this.currentLocale);
    },
    languages() {
      return i18n.languages;
    }
  },
  watch: {
    $route() {
      this.isMobileMenuOpen = false;
      this.isLangOpen = false;
    }
  },
  methods: {
    toggleMobileMenu() {
      this.isMobileMenuOpen = !this.isMobileMenuOpen;
    },
    toggleLang() {
      this.isLangOpen = !this.isLangOpen;
    },
    switchLang(lang) {
      i18n.setLocale(lang);
      this.isLangOpen = false;
    },
    scrollToTop() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    },
    langFlag(code) {
      const flags = {
        en: 'data:image/svg+xml,' + encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 480"><g fill-rule="evenodd" stroke-width="1pt"><path fill="#bd3d44" d="M0 0h960v480H0z"/><path fill="#fff" d="M0 57.6h960M0 134.4h960M0 211.2h960M0 288h960M0 364.8h960M0 441.6h960"/><path fill="#19267c" d="M0 115.2h960M0 249.6h960M0 384h960"/></g></svg>'),
        am: 'data:image/svg+xml,' + encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 480"><g fill-rule="evenodd" stroke-width="1pt"><path fill="#069a36" d="M0 0h640v480H0z"/><path fill="#f4dd11" d="M164.3 183.1l-64.4 88.3h128.7l-64.3-88.3z"/><path fill="#e93234" d="M164.3 208.6l-37.2 62.8h74.3L164.3 208.6z"/></g></svg>'),
      };
      return flags[code] || flags['en'];
    }
  }
};
</script>

<style scoped>
@media (max-width: 1024px) {
  .l-wrap {
    position: relative;
  }

  .m-menu {
    display: block;
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 20;
    cursor: pointer;
  }

  .m-menu span {
    display: block;
    width: 24px;
    height: 3px;
    margin: 5px 0;
    background: #002E72;
    transition: all 0.3s ease;
  }

  .m-menu.active span:nth-child(1) {
    transform: translateY(8px) rotate(45deg);
  }

  .m-menu.active span:nth-child(2) {
    opacity: 0;
  }

  .m-menu.active span:nth-child(3) {
    transform: translateY(-8px) rotate(-45deg);
  }

  .head-nav {
    display: none;
    position: absolute;
    left: 0;
    right: 0;
    top: 100%;
    background: #fff;
    border-top: 1px solid #eee;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    z-index: 15;
  }

  .head-nav.active {
    display: block;
  }

  .head-nav .nav-ul {
    flex-direction: column;
    padding: 8px 15px;
  }

  .head-nav .nav-ul > li,
  .head-nav .nav-ul > li > a {
    width: 100%;
  }

  .head-nav .nav-ul > li > a {
    display: block;
    padding: 12px 0;
    color: #002E72;
  }
}
.lang-drop.active {
  display: block !important;
}
</style>
