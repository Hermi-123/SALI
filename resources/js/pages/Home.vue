<template>
  <div class="index">
    <section class="home-banner">
      <div class="swiper" id="indexbanner" style="position: relative; overflow: hidden;">
        <div class="swiper-wrapper" :style="{ transform: `translateX(${-currentSlide * 100}%)`, display: 'flex', transition: 'transform 0.5s ease-in-out', width: '100%' }">
          <div class="swiper-slide" v-for="(slide, idx) in translatedSlides" :key="idx" style="flex: 0 0 100%; width: 100%;">
            <router-link :to="slide.link" :title="$t(slide.title)">
              <img :src="slide.image" :alt="$t(slide.title)" width="1920" height="900" style="width: 100%; display: block;" />
            </router-link>
          </div>
        </div>
        <div class="swiper-pagination banner-pagination">
          <span
            v-for="(slide, idx) in slides"
            :key="idx"
            class="swiper-pagination-bullet"
            :class="{ 'swiper-pagination-bullet-active': idx === currentSlide }"
            @click="setSlide(idx)"
            style="cursor: pointer;"
          ></span>
        </div>
        <div class="bannerswiper-prev" @click="prevSlide" style="cursor: pointer;"><em class="iconfont icon-left-arrow"></em></div>
        <div class="bannerswiper-next" @click="nextSlide" style="cursor: pointer;"><em class="iconfont icon-right-arrow"></em></div>
      </div>
    </section>

    <section class="home-about">
      <div class="l-wrap">
        <div class="aboutinfo">
          <div class="home-icon"></div>
          <h1 class="home-title">{{ $t('home_about_title') }}</h1>
          <p>{{ $t('home_about_text') }}</p>
          <router-link to="/about-us" class="more" rel="nofollow" aria-label="view more">
            {{ $t('home_about_more') }}
            <em class="iconfont icon-right-arrow"></em>
          </router-link>
        </div>
        <div class="aboutimg">
          <img alt="about us" title="about us" loading="lazy" src="https://www.sali-group.com/uploads/27152/products/2025091610581516889.png?size=x0" />
        </div>
      </div>
    </section>

    <section class="home-choose">
      <div class="l-wrap">
        <div class="left">
          <div class="home-icon"></div>
          <h2 class="home-title">{{ $t('home_why_title') }}</h2>
          <p>{{ $t('home_why_text') }}</p>
          <router-link to="/about-us" class="home-more" rel="nofollow" aria-label="view more">{{ $t('home_why_more') }}</router-link>
        </div>
        <div class="right">
          <ul>
            <li>
              <em class="iconfont icon-jidishengchan"></em>
              <div class="p1">{{ $t('home_why_p1_title') }}</div>
              <div class="p2">{{ $t('home_why_p1_text') }}</div>
            </li>
            <li>
              <em class="iconfont icon-a-08zhiliang-xianxing"></em>
              <div class="p1">{{ $t('home_why_p2_title') }}</div>
              <div class="p2">{{ $t('home_why_p2_text') }}</div>
            </li>
            <li>
              <em class="iconfont icon-a-dingzhi1"></em>
              <div class="p1">{{ $t('home_why_p3_title') }}</div>
              <div class="p2">{{ $t('home_why_p3_text') }}</div>
            </li>
            <li>
              <em class="iconfont icon-jishuzhichi"></em>
              <div class="p1">{{ $t('home_why_p4_title') }}</div>
              <div class="p2">{{ $t('home_why_p4_text') }}</div>
            </li>
          </ul>
        </div>
      </div>
    </section>

    <section class="home-cate">
      <div class="l-wrap">
        <div class="homecate-top">
          <div class="left">
            <div class="home-icon"></div>
            <h3 class="home-title">{{ $t('home_products_title') }}</h3>
          </div>
          <div class="right">
            <router-link to="/products" rel="nofollow" aria-label="view more">{{ $t('home_products_all') }} <em class="iconfont icon-right1"></em></router-link>
          </div>
        </div>
        <ul class="list">
          <li v-for="(cat, idx) in translatedCategories" :key="idx">
            <router-link to="/products" class="lazy-wrap img" :title="cat.name">
              <img class="lazy" :src="cat.image" :alt="cat.name" style="width: 100%; display: block;" />
            </router-link>
            <router-link to="/products" class="title">
              <span class="line1">{{ cat.name }}</span>
              <em class="iconfont icon-right-arrow"></em>
            </router-link>
          </li>
        </ul>
      </div>
    </section>

    <section class="home-projects">
      <div class="l-wrap">
        <h3 class="home-title">{{ $t('home_craftsman_title') }}</h3>
        <p>{{ $t('home_craftsman_text') }}</p>
        <div class="video">
          <iframe width="100%" height="600" src="https://www.youtube.com/embed/4SME_CIuTSo" title="SALI's Craftsman Journey" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
      </div>
    </section>

    <section class="home-pro">
      <div class="l-wrap">
        <h4 class="home-title">{{ $t('home_hot_title') }}</h4>
        <ul class="list">
          <li v-for="(pro, idx) in translatedHotProducts" :key="idx">
            <router-link to="/products" class="lazy-wrap img" :title="pro.name">
              <img :src="pro.image" width="400" height="400" :alt="pro.name" :title="pro.name" style="width:100%; display:block;" />
              <div class="pro-meta"></div>
            </router-link>
            <div class="info">
              <router-link to="/products" class="line2 title">{{ pro.name }}</router-link>
              <p class="line2 text">{{ pro.desc }}</p>
            </div>
          </li>
        </ul>
        <div class="more">
          <router-link to="/products" class="home-more" rel="nofollow" aria-label="view more">{{ $t('home_hot_more') }} <em class="iconfont icon-right-arrow"></em></router-link>
        </div>
      </div>
    </section>

    <section class="home-news">
      <div class="l-wrap">
        <h4 class="home-title">{{ $t('home_news_title') }}</h4>
        <ul class="list">
          <li v-for="(news, idx) in translatedNews" :key="idx">
            <a href="javascript:void(0);" class="lazy-wrap img" :title="$t(news.title)" style="pointer-events: none;">
              <img :src="news.image" width="450" height="300" :alt="$t(news.title)" />
            </a>
            <div class="info">
              <div class="date">{{ $t(news.date) }}</div>
              <a href="javascript:void(0);" class="title line2" style="pointer-events: none;">{{ $t(news.title) }}</a>
              <div class="text line2">{{ $t(news.desc) }}</div>
              <a href="javascript:void(0);" class="more" rel="nofollow" aria-label="view more" style="pointer-events: none;">{{ $t('home_news_more') }}
                <em class="iconfont icon-right-arrow"></em>
              </a>
            </div>
          </li>
        </ul>
      </div>
    </section>

    <section class="home-footintro">
      <div class="l-wrap">
        <h5 class="home-title">{{ $t('home_contact_title') }}</h5>
        <p>{{ $t('home_contact_text') }}</p>
        <router-link to="/contact-us" class="home-more" rel="nofollow" aria-label="view more">{{ $t('home_contact_btn') }}</router-link>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  name: 'Home',
  data() {
    return {
      currentSlide: 0,
      slideInterval: null,
      slides: [
        { title: 'banner_title_1', link: '/products', image: 'https://www.sali-group.com/uploads/27152/banner/2026032503122295f96.jpg?size=1920x0' },
        { title: 'banner_title_2', link: '/products', image: 'https://www.sali-group.com/uploads/27152/banner/20260326014637bdfc6.jpg?size=1920x0' },
        { title: 'banner_title_3', link: '/products', image: 'https://www.sali-group.com/uploads/27152/banner/20251223091958461cb.jpg?size=1920x0' },
        { title: 'banner_title_4', link: '/products', image: 'https://www.sali-group.com/uploads/27152/banner/202509100319028e007.jpg?size=1920x0' }
      ],
      categories: [
        { nameKey: 'category_abrasives_tools', image: 'https://www.sali-group.com/uploads/27152/list/n202509191722487c711.jpg' },
        { nameKey: 'category_hand_tools', image: 'https://www.sali-group.com/uploads/27152/list/n202509191723206d6bf.jpg' },
        { nameKey: 'category_power_tools', image: 'https://www.sali-group.com/uploads/27152/list/n20250917151423b1cd1.jpg' },
        { nameKey: 'category_air_tools', image: 'https://www.sali-group.com/uploads/27152/list/n2025091715152938d62.jpg' },
        { nameKey: 'category_cordless_tools', image: 'https://www.sali-group.com/uploads/27152/list/n202509171515557dd6e.jpg' }
      ],
      hotProducts: [
        { nameKey: 'product_es_diamond_saw_blade', descKey: 'product_es_diamond_saw_blade_desc', image: 'https://www.sali-group.com/uploads/27152/small/sali-es-diamond-saw-bladee2b17.png?size=400x0' },
        { nameKey: 'product_oil_pump', descKey: 'product_oil_pump_desc', image: 'https://www.sali-group.com/uploads/27152/small/hot-selling-waterproof-safety-switch-dc-oil0dd26.jpg?size=400x0' },
        { nameKey: 'product_diesel_transfer_pump', descKey: 'product_diesel_transfer_pump_desc', image: 'https://www.sali-group.com/uploads/27152/small/wholesale-high-power-diesel-transfer-pumpd3883.jpg?size=400x0' },
        { nameKey: 'product_high_efficiency_pump', descKey: 'product_high_efficiency_pump_desc', image: 'https://www.sali-group.com/uploads/27152/small/high-efficiency-diesel-transfer-pump1c133.jpg?size=400x0' },
        { nameKey: 'product_pressure_oil_pump', descKey: 'product_pressure_oil_pump_desc', image: 'https://www.sali-group.com/uploads/27152/small/wholesale-high-pressure-12v-dc-oil-pump5e591.jpg?size=400x0' },
        { nameKey: 'product_transfer_pump', descKey: 'product_transfer_pump_desc', image: 'https://www.sali-group.com/uploads/27152/small/sali-high-efficiency-transfer-12v-dc-oil-pumpccb42.jpg?size=400x0' },
        { nameKey: 'product_metal_cutting_disc', descKey: 'product_metal_cutting_disc_desc', image: 'https://www.sali-group.com/uploads/27152/small/sali-3-inch-metal-cutting-disc90b3c.jpg?size=400x0' },
        { nameKey: 'product_flap_disc', descKey: 'product_flap_disc_desc', image: 'https://www.sali-group.com/uploads/27152/small/sali-ca-flap-disc72952.jpg?size=400x0' }
      ],
      newsList: [
        { titleKey: 'news_nigerian_1', descKey: 'news_nigerian_1_desc', dateKey: 'news_date_may_29_2026', image: 'https://www.sali-group.com/uploads/27152/news/n20260529143330cb8e6.jpg' },
        { titleKey: 'news_nigerian_2', descKey: 'news_nigerian_2_desc', dateKey: 'news_date_may_29_2026', image: 'https://www.sali-group.com/uploads/27152/news/n20260529142535110c5.jpg' },
        { titleKey: 'news_canton_fair', descKey: 'news_canton_fair_desc', dateKey: 'news_date_apr_13_2026', image: 'https://www.sali-group.com/uploads/27152/news/n202604131429120c8a2.jpg' }
      ]
    };
  },
  computed: {
    translatedSlides() {
      return this.slides.map((slide) => ({ ...slide, title: this.$t(slide.title) }));
    },
    translatedCategories() {
      return this.categories.map((category) => ({ ...category, name: this.$t(category.nameKey) }));
    },
    translatedHotProducts() {
      return this.hotProducts.map((product) => ({
        ...product,
        name: this.$t(product.nameKey),
        desc: this.$t(product.descKey)
      }));
    },
    translatedNews() {
      return this.newsList.map((news) => ({
        ...news,
        title: this.$t(news.titleKey),
        desc: this.$t(news.descKey),
        date: this.$t(news.dateKey)
      }));
    }
  },
  mounted() {
    this.startSlideShow();
  },
  beforeUnmount() {
    this.stopSlideShow();
  },
  methods: {
    startSlideShow() {
      this.slideInterval = setInterval(() => { this.nextSlide(); }, 5000);
    },
    stopSlideShow() {
      if (this.slideInterval) clearInterval(this.slideInterval);
    },
    nextSlide() {
      this.currentSlide = (this.currentSlide + 1) % this.slides.length;
    },
    prevSlide() {
      this.currentSlide = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
    },
    setSlide(idx) {
      this.currentSlide = idx;
      this.stopSlideShow();
      this.startSlideShow();
    }
  }
};
</script>

<style scoped>
.swiper-pagination-bullet {
  display: inline-block;
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background: rgba(255,255,255,0.5);
  margin: 0 5px;
  transition: all 0.3s;
}
.swiper-pagination-bullet-active {
  background: #fff;
  width: 24px;
  border-radius: 6px;
}
</style>
