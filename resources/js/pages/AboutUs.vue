<template>
  <div class="singgle-main">
    <div class="banner-inner">
      <div class="banner-img pagesbanner" style="background-image: url('https://www.sali-group.com/uploads/27152/banner/2026032503122295f96.jpg?size=1920x0');"></div>
      <div class="banner-content">
        <div class="l-wrap">
          <h1 class="banner-title-h1">{{ $t('about_banner_title') }}</h1>
          <div class="banner-breadcrumbs">
            <router-link to="/" class="link-home" :title="$t('home_label')"><em class="iconfont icon-home"></em>{{ $t('home_label') }}</router-link> / <span>{{ $t('about_breadcrumb') }}</span>
          </div>
        </div>
      </div>
    </div>
    <section class="common-main about-us">
      <div class="l-wrap">
        <div class="page-main">
          <article>
            <div class="kche-wrap-width">
              <div class="kche-t114">
                <div class="kche-t114-content">
                  <div class="kche-t114-img">
                    <iframe src="https://www.youtube.com/embed/m_4LDbSYL14" width="560" height="315" scrolling="no" frameborder="0" name="Cut, Grind, Polish, Drill, Do It All." title="YouTube video player" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen="true"></iframe>
                  </div>
                  <div class="kche-t114-info">
                    <p class="kche-bg-theme kche-t114-into">&nbsp;</p>
                    <div class="kche-t114-title"><strong>{{ $t('about_company_profile') }}</strong></div>
                    <div class="kche-t114-des">
                      <p>{{ $t('about_company_profile_text') }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <p>&nbsp;</p>

            <div class="kche-wrap-width">
              <div class="kche-t107">
                <div class="kche-t107-content">
                  <div class="kche-t107-l-text">
                    <p class="kche-bg-theme kche-t107-into">&nbsp;</p>
                    <div class="kche-t107-des">
                      <p>{{ $t('about_mission_text') }}</p>
                      <p>{{ $t('about_factory_text') }}</p>
                    </div>
                  </div>
                  <div class="kche-t107-r-img">
                    <img title="Company Headquarters" alt="Company Headquarters" loading="lazy" src="https://www.sali-group.com/Content/uploads/2022625764/202205111656027dc05870cd6c4bca8db6676e17c32502.jpg" />
                  </div>
                </div>
              </div>
            </div>

            <div class="kche-wrap-width1">
              <div class="kche-t10">
                <h2 class="kche-bg-theme kche-white"><strong>{{ $t('about_path_title') }}</strong></h2>
              </div>
            </div>

            <div class="kche-wrap-width">
              <div class="kche-t129">
                <div class="kche-t129-list">
                  <div v-for="item in timeline" :key="item.key" class="kche-t129-item">
                    <div class="kche-bg-theme kche-t129-item-style"><div class="kche-bg-theme">&nbsp;</div></div>
                    <div>
                      <p>{{ $t(item.text) }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="kche-wrap-width">
              <div class="kche-t114">
                <div class="kche-t114-content">
                  <div class="kche-t114-img">
                    <iframe src="https://www.youtube.com/embed/Do_HQ6qjI_o" width="560" height="315" scrolling="no" frameborder="0" title="YouTube video player" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen="true"></iframe>
                  </div>
                  <div class="kche-t114-info">
                    <p class="kche-bg-theme kche-t114-into">&nbsp;</p>
                    <div class="kche-t114-title"><strong>{{ $t('about_brand_title') }}</strong></div>
                    <div class="kche-t114-des">
                      <ul style="padding-left:20px" class="pro-ulli1">
                        <li style="list-style-type: disc;">{{ $t('about_positioning') }}: {{ $t('about_positioning_text') }}</li>
                        <li style="list-style-type: disc;">{{ $t('about_tagline') }}: {{ $t('about_tagline_text') }}</li>
                      </ul>
                      <p><strong>{{ $t('about_best_title') }}</strong></p>
                      <p><strong>{{ $t('about_to_be_top_a') }}</strong></p>
                      <ul style="padding-left:20px" class="pro-ulli1">
                        <li v-for="brand in brandItems" :key="brand.title" style="list-style-type: disc;">{{ $t(brand.title) }}: {{ $t(brand.text) }}</li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="kche-wrap-width">
              <div class="kche-t86">
                <div class="kche-t86-content">
                  <h5><strong>{{ $t('about_name_title') }}</strong></h5>
                  <div class="kche-t86-list">
                    <div v-for="item in nameItems" :key="item.key" class="kche-t86-item-flex">
                      <div class="kche-item-l"><em :class="item.icon"></em></div>
                      <div class="kche-item-r">
                        <p class="kche-item-tit"><strong>{{ $t(item.title) }}</strong></p>
                        <div class="kche-item-text">
                          <p>{{ $t(item.text) }}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="kche-wrap-width1">
              <div class="kche-t10">
                <h2 class="kche-bg-theme kche-white"><strong>{{ $t('about_culture_title') }}</strong></h2>
              </div>
            </div>

            <p>&nbsp;</p>

            <ul style="padding-left:20px" class="pro-ulli1">
              <li v-for="item in cultureItems" :key="item.title" style="list-style-type: disc;"><strong>{{ $t(item.title) }}:</strong> {{ $t(item.text) }}</li>
            </ul>

            <p>&nbsp;</p>

            <div class="kche-wrap-width1">
              <div class="kche-t10">
                <h2 class="kche-bg-theme kche-white"><strong>{{ $t('about_advantages_title') }}</strong></h2>
              </div>
            </div>

            <p>&nbsp;</p>

            <ul style="padding-left:20px" class="pro-ulli1">
              <li v-for="item in advantages" :key="item" style="list-style-type: disc;">{{ $t(item) }}</li>
            </ul>
          </article>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  name: 'AboutUs',
  computed: {
    timeline() {
      return [
        { key: '2003', text: 'about_path_2003' },
        { key: '2010', text: 'about_path_2010' },
        { key: '2016', text: 'about_path_2016' },
        { key: '2017', text: 'about_path_2017' },
        { key: '2018', text: 'about_path_2018' },
        { key: '2019', text: 'about_path_2019' },
        { key: '2020', text: 'about_path_2020' },
        { key: '2021', text: 'about_path_2021' },
        { key: '2022', text: 'about_path_2022' },
        { key: '2023', text: 'about_path_2023' },
        { key: '2025', text: 'about_path_2025' },
        { key: 'future', text: 'about_path_future' }
      ];
    },
    brandItems() {
      return [
        { title: 'about_brand_value', text: 'about_brand_value_text' },
        { title: 'about_brand_personality', text: 'about_brand_personality_text' },
        { title: 'about_brand_functional', text: 'about_brand_functional_text' },
        { title: 'about_brand_emotional', text: 'about_brand_emotional_text' }
      ];
    },
    nameItems() {
      return [
        { key: 's', icon: 'icon-kche-clearall kchefont', title: 'about_name_s', text: 'about_name_s_text' },
        { key: 'a', icon: 'icon-kche-click kchefont', title: 'about_name_a', text: 'about_name_a_text' },
        { key: 'l', icon: 'icon-kche-recycle1 kchefont', title: 'about_name_l', text: 'about_name_l_text' },
        { key: 'i', icon: 'icon-kche-indeterminate kchefont', title: 'about_name_i', text: 'about_name_i_text' }
      ];
    },
    cultureItems() {
      return [
        { title: 'about_culture_mission', text: 'about_culture_mission_text' },
        { title: 'about_culture_vision', text: 'about_culture_vision_text' },
        { title: 'about_culture_values', text: 'about_culture_values_text' }
      ];
    },
    advantages() {
      return [
        'about_adv_skus',
        'about_adv_supplier',
        'about_adv_inspection',
        'about_adv_stock',
        'about_adv_logistics',
        'about_adv_team',
        'about_adv_customers'
      ];
    }
  }
};
</script>
