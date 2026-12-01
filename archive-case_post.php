<?php get_header(); ?>

<!-- メディア一覧（archive-media_post.php）と同じ見た目にするため、id はメディア一覧と共通の media_post を使用 -->
<main id="media_post" class="case-insights">
  <div class="p_header">
    <?php get_template_part('template-parts/p-header'); ?>
    <div class="inner">
      <div class="sec_title">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/title.png" alt="">
        <div class="sec_title_text">
          <h1>Case</h1>
          <p class="sec_title_jp">事例</p>
        </div>
      </div>
    </div>
  </div>

  <section class="section-archive section">
    <div class="inner">

      <?php
      // 公開記事のある1次カテゴリー（functions.php の get_case_terms()）
      $terms = get_case_terms('case_sector');
      ?>

      <?php if (!empty($terms)) : ?>
        <!-- タブ・SP用ドロップダウン（1次カテゴリー。「すべて」を選択中にする） -->
        <?php get_template_part('template-parts/case/sector-tabs', null, array('current' => null)); ?>

        <!-- 1次カテゴリごとのセクション -->
        <?php foreach ($terms as $term) : ?>

          <?php
          $term_url = get_case_sector_url($term);
          $sector_query = new WP_Query(array(
            'post_type'      => 'case_post',
            'posts_per_page' => 4,
            'no_found_rows'  => true, // 4件だけ表示するので、全体の件数は数えない
            'tax_query'      => array(
              array(
                'taxonomy' => 'case_sector',
                'field'    => 'slug',
                'terms'    => $term->slug,
              ),
            ),
          ));
          ?>

          <?php if ($sector_query->have_posts()) : ?>
            <div class="media_section mt-60">
              <!-- カテゴリ名 + もっと見るボタン -->
              <div class="media_section__cat-title">
                <!-- カテゴリ名 -->
                <h2 class="bold"><?php echo esc_html($term->name); ?></h2>
                <!-- もっと見るボタン -->
                <div class="sp-none">
                  <a class="more_btn" href="<?php echo esc_url($term_url); ?>">
                    <p class="line-height-1 medium">もっと見る</p>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/more-btn_arrow.svg" alt="矢印">
                  </a>
                </div>
              </div>

              <ul class="archive__list mt-24 pb-4">
                <?php while ($sector_query->have_posts()) : $sector_query->the_post(); ?>
                  <?php get_template_part('template-parts/case/card'); ?>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
              </ul>

              <div class="pc-none center">
                <a class="more_btn mt-60 text-center" href="<?php echo esc_url($term_url); ?>">
                  <p class="line-height-1 medium">もっと見る</p>
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/more-btn_arrow.svg" alt="矢印">
                </a>
              </div>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      <?php else : ?>
        <p class="center no-post">準備中</p>
      <?php endif; ?>
    </div>
  </section>

  <?php get_sidebar('contact'); ?>

</main>

<?php get_footer(); ?>
