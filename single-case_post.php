<?php get_header(); ?>

<?php
// 記事のURLに使う1次・3次カテゴリー（functions.php の get_case_post_url_terms()。どちらかが未設定なら空）
$url_terms      = get_case_post_url_terms(get_the_ID());
$current_sector = !empty($url_terms) ? $url_terms['case_sector'] : null;
$current_service = !empty($url_terms) ? $url_terms['case_service'] : null;
// 1次の一覧（/case/{1次}/）。パンくず・カテゴリー・一覧へ戻るボタンのリンク先
$sector_url = $current_sector ? home_url(get_case_term_path(array($current_sector))) : home_url('/case/');

?>

<!-- メディア記事（single-media_post.php）と同じ見た目にするため、id はメディア記事と共通の media_post_post を使用 -->
<main id="media_post_post" class="case-insights">
  <div class="breadcrumb-trail">
    <div class="breadcrumb-trail__contents">
      <p class="breadcrumb-trail__contents__item"><a href="<?php echo esc_url(home_url('/case/')); ?>">CASE</a></p>
      <img class="breadcrumb-trail__contents__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/breadcrumb_arrow.png" alt="矢印">

      <!-- パンくず：CASE › 1次（一覧へのリンク） › 3次（3次の一覧ページはないのでリンクなし） › 記事タイトル -->
      <?php if ($current_sector) : ?>
        <p class="breadcrumb-trail__contents__item">
          <a href="<?php echo esc_url($sector_url); ?>"><?php echo esc_html($current_sector->name); ?></a>
        </p>
        <img class="breadcrumb-trail__contents__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/breadcrumb_arrow.png" alt="矢印">
        <p class="breadcrumb-trail__contents__item"><?php echo esc_html($current_service->name); ?></p>
        <img class="breadcrumb-trail__contents__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/breadcrumb_arrow.png" alt="矢印">
      <?php endif; ?>
      <p class="breadcrumb-trail__contents__title"><?php the_title() ?></p>
    </div>
  </div>

  <section class="section-post section">
    <div class="inner">
      <div class="post_contents radius-24">
        <!-- タイトル -->
        <h1><?php the_title() ?></h1>

        <!-- 日付・カテゴリ -->
        <div class="title-info mb-32">
          <!-- カテゴリ（1次のみ。1次の一覧へのリンク） -->
          <?php if ($current_sector) : ?>
            <a href="<?php echo esc_url($sector_url); ?>">
              <p class="category medium"><?php echo esc_html($current_sector->name); ?></p>
            </a>
          <?php endif; ?>

          <!-- 日付 -->
          <p class="date medium">
            <?php echo get_the_date('Y.n.j'); ?>
          </p>
        </div>

        <!-- サムネイル -->
        <?php if (has_post_thumbnail()) : ?>
          <div class="post_thumbnail mb-12">
            <?php the_post_thumbnail(); ?>
          </div>
        <?php endif; ?>

        <!-- 内容 -->
        <div class="post_content"><?php the_content() ?></div>

      </div>

      <div class="mt-80">
        <!-- 1次の一覧へ戻る（1次が未設定なら /case/ へ） -->
        <a class="back_btn center line-height-1 radius-16" href="<?php echo esc_url($sector_url); ?>">
          <p class="text-center"><?php echo $current_sector ? esc_html($current_sector->name) . ' ' : ''; ?>一覧へ戻る</p>
        </a>
      </div>
    </div>
  </section>


  <!-- 関連記事（同じ1次カテゴリーの最新記事4件。表示中の記事は除く） -->
  <?php if ($current_sector) : ?>
    <?php
    $related_query = new WP_Query(array(
      'post_type'      => 'case_post',
      'posts_per_page' => 4,
      'post__not_in'   => array(get_the_ID()),
      'no_found_rows'  => true,
      'tax_query'      => array(
        array(
          'taxonomy' => 'case_sector',
          'field'    => 'slug',
          'terms'    => $current_sector->slug,
        ),
      ),
    ));
    ?>

    <?php if ($related_query->have_posts()) : ?>
      <section class="section-archive section">
        <div class="inner">
          <div class="media_section__cat-title">
            <h2 class="bold">関連記事</h2>
            <!-- もっと見る：1次の一覧へ -->
            <div class="sp-none">
              <a class="more_btn" href="<?php echo esc_url($sector_url); ?>">
                <p class="line-height-1 medium">もっと見る</p>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/more-btn_arrow.svg" alt="矢印">
              </a>
            </div>
          </div>

          <!-- カードは一覧ページと同じ（template-parts/case/card.php） -->
          <ul class="archive__list mt-40">
            <?php while ($related_query->have_posts()) : $related_query->the_post(); ?>
              <?php get_template_part('template-parts/case/card'); ?>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
          </ul>
          <div class="pc-none center">
            <a class="more_btn mt-60" href="<?php echo esc_url($sector_url); ?>">
              <p class="line-height-1 medium">もっと見る</p>
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/more-btn_arrow.svg" alt="矢印">
            </a>
          </div>
        </div>
      </section>
    <?php endif; ?>
  <?php endif; ?>

  <div class="post_content">
    <?php get_sidebar('contact'); ?>
  </div>

</main>

<?php get_footer(); ?>
