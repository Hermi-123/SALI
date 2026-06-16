<template>
  <div class="singgle-main">
    <div class="banner-inner">
      <div class="banner-img pagesbanner" style="background-image: url('https://www.sali-group.com/uploads/27152/banner/2026032503122295f96.jpg?size=1920x0');"></div>
      <div class="banner-content">
        <div class="l-wrap">
          <h1 class="banner-title-h1">{{ $t('contact_banner_title') }}</h1>
          <div class="banner-breadcrumbs">
            <router-link to="/" class="link-home" :title="$t('home_label')"><em class="iconfont icon-home"></em>{{ $t('home_label') }}</router-link> / <span>{{ $t('contact_breadcrumb') }}</span>
          </div>
        </div>
      </div>
    </div>
    <section class="common-main contact-us">
      <div class="l-wrap">
        <div class="page-main">
          <article>
            <ul class="contactlist pro-ulli1">
              <li>
                <div class="icon"><em class="icon-phone iconfont"></em></div>
                <div class="info">
                  <div class="p1">{{ $t('contact_call') }}</div>
                  <div class="p2"><a href="tel:+251963630911">0963630911</a></div>
                </div>
              </li>
              <li>
                <div class="icon"><em class="icon-adress iconfont"></em></div>
                <div class="info">
                  <div class="p1">{{ $t('contact_visit') }}</div>
                  <div class="p2" style="font-size: 14px; line-height: 1.4; color: #666;">Piasa</div>
                </div>
              </li>
              <li>
                <div class="icon"><em class="icon-email1 iconfont"></em></div>
                <div class="info">
                  <div class="p1">{{ $t('contact_email_label') }}</div>
                  <div class="p2"><a href="mailto:abeladane65@gmail.com">abeladane65@gmail.com</a></div>
                </div>
              </li>
            </ul>

            <p>&nbsp;</p>
            <p>&nbsp;</p>

            <div class="l-wrap">
              <div class="contactbox">
                <div class="contactimg">
                  <div class="p1">{{ $t('contact_get_in_touch') }}</div>
                  <div class="p2">{{ $t('contact_details') }} <span>{{ $t('contact_details') }}</span></div>
                  <div class="p3">{{ $t('contact_details_text') }}</div>
                  <ul class="list pro-ulli1">
                    <li>
                      <em class="icon-adress iconfont"></em>
                      <p>Piasa</p>
                    </li>
                    <li>
                      <em class="icon-email1 iconfont"></em>
                      <p><a href="mailto:abeladane65@gmail.com">abeladane65@gmail.com</a></p>
                    </li>
                    <li>
                      <em class="icon-phone iconfont"></em>
                      <p><a href="tel:+251914199364">0914199364</a></p>
                    </li>
                  </ul>
                </div>

                <div class="contactfeedback">
                  <div class="feedback-form-container" style="padding: 20px; background: #f9f9f9; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <h6 style="font-size: 18px; margin-bottom: 20px; font-weight: bold; color: #002E72; text-transform: uppercase;">{{ $t('contact_form_title') }}</h6>
                    <form @submit.prevent="submitInquiry">
                      <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: bold;">{{ $t('contact_form_name') }} *</label>
                        <input type="text" v-model="form.name" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" />
                      </div>
                      <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: bold;">{{ $t('contact_form_email') }} *</label>
                        <input type="email" v-model="form.email" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" />
                      </div>
                      <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: bold;">{{ $t('contact_form_phone') }}</label>
                        <input type="text" v-model="form.phone" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" />
                      </div>
                      <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: bold;">{{ $t('contact_form_message') }} *</label>
                        <textarea v-model="form.message" required rows="4" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
                      </div>
                      <button type="submit" style="background: #002E72; color: #fff; padding: 10px 25px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; text-transform: uppercase; width: 100%;">{{ $t('contact_form_send') }}</button>
                      
                      <div v-if="submitStatus" :style="{ marginTop: '15px', padding: '10px', borderRadius: '4px', textAlign: 'center', backgroundColor: submitStatus === 'success' ? '#e6f4ea' : '#fce8e6', color: submitStatus === 'success' ? '#137333' : '#c5221f' }">
                        {{ submitStatus === 'success' ? $t('contact_form_success') : $t('contact_form_error') }}
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>

            <p>
              <iframe :src="mapSrc" width="100%" height="450" :title="$t('contact_map_title')" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" style="border: 0"></iframe>
            </p>
          </article>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  name: 'ContactUs',
  data() {
    return {
      form: {
        name: '',
        email: '',
        phone: '',
        message: ''
      },
      submitStatus: null
    };
  },
  computed: {
    mapSrc() {
      const locale = this.$i18n.locale === 'am' ? 'am' : 'en';
      return `https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3940.5269784570656!2d38.78310321528646!3d9.00645699131666!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x164b85aafbc29a8d%3A0xa193d56d9a5b3f2e!2sBole%20Rd%2C%20Addis%20Ababa!5e0!3m2!1s${locale}!2set!4v1655101010101`;
    }
  },
  methods: {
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
