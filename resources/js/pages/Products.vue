<template>
  <div class="protype-main">
    <div class="banner-inner">
      <div class="banner-img pagesbanner" style="background-image: url('https://www.sali-group.com/uploads/27152/banner/2026032503122295f96.jpg?size=1920x0');"></div>
      <div class="banner-content">
        <div class="l-wrap">
          <h1 class="banner-title-h1">{{ $t('products_banner_title') }}</h1>
          <div class="banner-breadcrumbs">
            <router-link to="/" class="link-home" :title="$t('home_label')"><em class="iconfont icon-home"></em>{{ $t('home_label') }}</router-link> / <span>{{ $t('products_breadcrumb') }}</span>
          </div>
        </div>
      </div>
    </div>
    
    <section class="common-main">
      <div class="l-wrap">
        <div class="page-main">
          <ul class="procate">
            <li v-for="(cat, idx) in translatedCategories" :key="idx">
              <a href="javascript:void(0);" class="lazy-wrap img" :title="cat.name" style="pointer-events: none;">
                <img :src="cat.image" width="500" height="500" class="lazy" :alt="cat.name" style="width: 100%; display: block;">
              </a>
              <div class="info">
                <a href="javascript:void(0);" class="title line2" style="pointer-events: none;">{{ cat.name }}</a>
                <p class="text line3">{{ cat.desc }}</p>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </section>
    
    <div class="pro-maylink">
      <div class="l-wrap">
        <h5 class="inquiry-title">{{ $t('products_recommended') }}</h5>
        <div class="swiper" id="maylinkswiper" style="position: relative; overflow: hidden;">
          <div class="swiper-wrapper maylink-list" :style="{ transform: `translateX(${-currentRecSlide * (100 / recVisibleCount)}%)`, display: 'flex', transition: 'transform 0.5s ease-in-out' }">
            <div class="swiper-slide" v-for="(pro, idx) in translatedRecommended" :key="idx" :style="{ flex: `0 0 ${100 / recVisibleCount}%`, width: `${100 / recVisibleCount}%`, boxSizing: 'border-box', padding: '0 10px' }">
              <div class="pro-img">
                <a href="javascript:void(0);" class="lazy-wrap" :title="pro.name" style="pointer-events: none;">
                  <img :src="pro.image" class="lazy" width="350" height="350" :alt="pro.name" style="width: 100%; display: block;">
                </a>
              </div>
              <div class="pro-info">
                <a href="javascript:void(0);" class="title line2" style="pointer-events: none;">{{ pro.name }}</a>
              </div>
            </div>
          </div>
          <div style="display: flex; justify-content: center; margin-top: 15px;">
            <button @click="prevRecSlide" style="background: #002E72; color: #fff; border: none; padding: 5px 15px; margin-right: 10px; cursor: pointer; border-radius: 3px;"><em class="iconfont icon-left-arrow"></em></button>
            <button @click="nextRecSlide" style="background: #002E72; color: #fff; border: none; padding: 5px 15px; cursor: pointer; border-radius: 3px;"><em class="iconfont icon-right-arrow"></em></button>
          </div>
        </div>
      </div>
    </div>

    <div class="protypefeedback" id="toinquiry">
      <div class="l-wrap">
        <h6 class="inquiry-title">{{ $t('products_inquiry_title') }}</h6>
        <div class="feedback-form-container" style="max-width: 600px; margin: 30px auto; padding: 20px; background: #f9f9f9; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
          <form @submit.prevent="submitInquiry">
            <div style="margin-bottom: 15px;">
              <label style="display: block; margin-bottom: 5px; font-weight: bold;">{{ $t('products_form_name') }} *</label>
              <input type="text" v-model="form.name" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" />
            </div>
            <div style="margin-bottom: 15px;">
              <label style="display: block; margin-bottom: 5px; font-weight: bold;">{{ $t('products_form_email') }} *</label>
              <input type="email" v-model="form.email" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" />
            </div>
            <div style="margin-bottom: 15px;">
              <label style="display: block; margin-bottom: 5px; font-weight: bold;">{{ $t('products_form_phone') }}</label>
              <input type="text" v-model="form.phone" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" />
            </div>
            <div style="margin-bottom: 15px;">
              <label style="display: block; margin-bottom: 5px; font-weight: bold;">{{ $t('products_form_message') }} *</label>
              <textarea v-model="form.message" required rows="5" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
            </div>
            <button type="submit" style="background: #002E72; color: #fff; padding: 10px 25px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; text-transform: uppercase; width: 100%;">{{ $t('products_form_submit') }}</button>
            
            <div v-if="submitStatus" :style="{ marginTop: '15px', padding: '10px', borderRadius: '4px', textAlign: 'center', backgroundColor: submitStatus === 'success' ? '#e6f4ea' : '#fce8e6', color: submitStatus === 'success' ? '#137333' : '#c5221f' }">
              {{ submitStatus === 'success' ? $t('products_form_success') : $t('products_form_error') }}
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Products',
  data() {
    return {
      currentRecSlide: 0,
      recVisibleCount: 3,
      form: {
        name: '',
        email: '',
        phone: '',
        message: ''
      },
      submitStatus: null,
      categories: [
        { nameKey: 'category_abrasives_tools', descKey: 'category_abrasives_tools_desc', image: 'https://www.sali-group.com/uploads/27152/list/n202509191722487c711.jpg' },
        { nameKey: 'category_diamond_wheels', descKey: 'category_diamond_wheels_desc', image: 'https://www.sali-group.com/uploads/202227152/p202203110937537782022.jpg' },
        { nameKey: 'category_saw_blades', descKey: 'category_saw_blades_desc', image: 'https://www.sali-group.com/uploads/27152/list/n202509191750080beaa.jpg' },
        { nameKey: 'category_wire_brush', descKey: 'category_wire_brush_desc', image: 'https://www.sali-group.com/uploads/27152/list/n20250919174619457ba.jpg' },
        { nameKey: 'category_drill_bit', descKey: 'category_drill_bit_desc', image: 'https://www.sali-group.com/uploads/27152/list/n202509191746439a74f.jpg' },
        { nameKey: 'category_hand_tools', descKey: 'category_hand_tools_desc', image: 'https://www.sali-group.com/uploads/27152/list/n202509191723206d6bf.jpg' },
        { nameKey: 'category_labor_insurance_tools', descKey: 'category_labor_insurance_tools_desc', image: 'https://www.sali-group.com/uploads/27152/list/n2025091917470754d03.jpg' },
        { nameKey: 'category_power_tools', descKey: 'category_power_tools_desc', image: 'https://www.sali-group.com/uploads/27152/list/n20250917151423b1cd1.jpg' },
        { nameKey: 'category_welding_tools', descKey: 'category_welding_tools_desc', image: 'https://www.sali-group.com/uploads/27152/list/n202509191745588d84d.jpg' },
        { nameKey: 'category_air_tools', descKey: 'category_air_tools_desc', image: 'https://www.sali-group.com/uploads/27152/list/n2025091715152938d62.jpg' },
        { nameKey: 'category_cordless_tools', descKey: 'category_cordless_tools_desc', image: 'https://www.sali-group.com/uploads/27152/list/n202509171515557dd6e.jpg' },
        { nameKey: 'category_generator', descKey: 'category_generator_desc', image: 'https://www.sali-group.com/uploads/27152/list/n20250919174535bb977.jpg' },
        { nameKey: 'category_water_pump', descKey: 'category_water_pump_desc', image: 'https://www.sali-group.com/uploads/27152/list/n20250919175034efbbc.jpg' },
        { nameKey: 'category_gardening_power_tools', descKey: 'category_gardening_power_tools_desc', image: 'https://www.sali-group.com/uploads/27152/list/n2025091917453018cc6.png' },
        { nameKey: 'category_tie_down_strap', descKey: 'category_tie_down_strap_desc', image: 'https://www.sali-group.com/uploads/27152/list/n20250919174338fb520.png' }
      ],
      recommended: [
        { nameKey: 'product_es_diamond_saw_blade', image: 'https://www.sali-group.com/uploads/27152/small/sali-es-diamond-saw-bladee2b17.png' },
        { nameKey: 'product_knife_wire_brush', image: 'https://www.sali-group.com/uploads/27152/small/sali-knife-wire-brush36b56.png' },
        { nameKey: 'product_buffing_polishing_wheel', image: 'https://www.sali-group.com/uploads/27152/small/sali-buffing-polishing-wheel1c6cb.jpg' },
        { nameKey: 'product_concrete_hole_saw', image: 'https://www.sali-group.com/uploads/27152/small/sali-concrete-hole-sawc7630.jpg' },
        { nameKey: 'product_oil_pump', image: 'https://www.sali-group.com/uploads/27152/small/hot-selling-waterproof-safety-switch-dc-oil0dd26.jpg' },
        { nameKey: 'product_diesel_transfer_pump', image: 'https://www.sali-group.com/uploads/27152/small/wholesale-high-power-diesel-transfer-pumpd3883.jpg' }
      ]
    };
  },
  computed: {
    translatedCategories() {
      return this.categories.map((category) => ({
        ...category,
        name: this.$t(category.nameKey),
        desc: this.$t(category.descKey)
      }));
    },
    translatedRecommended() {
      return this.recommended.map((product) => ({
        ...product,
        name: this.$t(product.nameKey)
      }));
    }
  },
  mounted() {
    this.updateVisibleCount();
    window.addEventListener('resize', this.updateVisibleCount);
  },
  beforeUnmount() {
    window.removeEventListener('resize', this.updateVisibleCount);
  },
  methods: {
    updateVisibleCount() {
      if (window.innerWidth <= 480) {
        this.recVisibleCount = 1;
      } else if (window.innerWidth <= 768) {
        this.recVisibleCount = 2;
      } else {
        this.recVisibleCount = 3;
      }
    },
    nextRecSlide() {
      if (this.currentRecSlide < this.recommended.length - this.recVisibleCount) {
        this.currentRecSlide++;
      } else {
        this.currentRecSlide = 0;
      }
    },
    prevRecSlide() {
      if (this.currentRecSlide > 0) {
        this.currentRecSlide--;
      } else {
        this.currentRecSlide = this.recommended.length - this.recVisibleCount;
      }
    },
    async submitInquiry() {
      try {
        const response = await fetch('/api/inquiry', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
          },
          body: JSON.stringify(this.form)
        });
        
        if (response.ok) {
          this.submitStatus = 'success';
          this.form = { name: '', email: '', phone: '', message: '' };
        } else {
          this.submitStatus = 'error';
        }
      } catch (e) {
        this.submitStatus = 'error';
      }
    }
  }
};
</script>
