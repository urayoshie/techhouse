<?php get_header(); ?>

<?php
// 1次・2次・3次カテゴリー（上の階層から順。functions.php の get_case_post_terms()）
$case_terms = get_case_post_terms(get_the_ID());

// 各カテゴリーの一覧ページへのリンク（例：スタートアップ → /case/startup/、Growth Capital → /case/startup/growth-capital/）
$case_links = array();
$path_terms = array();
foreach ($case_terms as $taxonomy => $term) {
  $path_terms[$taxonomy] = $term;
  $case_links[] = array(
    'term' => $term,
    'url'  => home_url(get_case_term_path($path_terms)),
  );
}
// いちばん下の階層（一覧へ戻るボタン・関連記事に使う）
$last_link = !empty($case_links) ? end($case_links) : null;
?>

<!-- メディア記事（single-media_post.php）と同じ見た目にするため、id はメディア記事と共通の media_post_post を使用 -->
<main id="media_post_post" class="case-insights">
  <div class="breadcrumb-trail">
    <div class="breadcrumb-trail__contents">
      <p class="breadcrumb-trail__contents__item"><a href="<?php echo esc_url(home_url('/case/')); ?>">CASE</a></p>
      <img class="breadcrumb-trail__contents__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/breadcrumb_arrow.png" alt="矢印">

      <?php foreach ($case_links as $case_link) : ?>
        <p class="breadcrumb-trail__contents__item">
          <a href="<?php echo esc_url($case_link['url']); ?>"><?php echo esc_html($case_link['term']->name); ?></a>
        </p>
        <img class="breadcrumb-trail__contents__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/common/breadcrumb_arrow.png" alt="矢印">
      <?php endforeach; ?>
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
          <!-- カテゴリ（1次・2次・3次） -->
          <?php foreach ($case_links as $case_link) : ?>
            <a href="<?php echo esc_url($case_link['url']); ?>">
              <p class="category medium"><?php echo esc_html($case_link['term']->name); ?></p>
            </a>
          <?php endforeach; ?>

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
        <?php if ($last_link) : ?>
          <a class="back_btn center line-height-1 radius-16" href="<?php echo esc_url($last_link['url']); ?>">
            <p class="text-center"><?php echo esc_html($last_link['term']->name); ?> 一覧へ戻る</p>
          </a>
        <?php else : ?>
          <a class="back_btn center line-height-1 radius-16" href="<?php echo esc_url(home_url('/case/')); ?>">
            <p class="text-center">一覧へ戻る</p>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </section>


  <!-- 関連記事（1次・2次・3次カテゴリーがすべて同じ記事） -->
  <?php if ($last_link) : ?>
    <?php
    $tax_query = array();
    foreach ($case_terms as $taxonomy => $term) {
      $tax_query[] = array(
        'taxonomy' => $taxonomy,
        'field'    => 'slug',
        'terms'    => $term->slug,
      );
    }
    $related_query = new WP_Query(array(
      'post_type'      => 'case_post',
      'posts_per_page' => 4,
      'post__not_in'   => array(get_the_ID()),
      'tax_query'      => $tax_query,
    ));
    ?>

    <?php if ($related_query->have_posts()) : ?>
      <section class="section-archive section">
        <div class="inner">
          <div class="media_section__cat-title">
            <h2 class="bold">「<?php echo esc_html($last_link['term']->name); ?>」の関連事例</h2>
            <div class="sp-none">
              <a class="more_btn" href="<?php echo esc_url($last_link['url']); ?>">
                <p class="line-height-1 medium">もっと見る</p>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/more-btn_arrow.svg" alt="矢印">
              </a>
            </div>
          </div>

          <ul class="archive__list mt-40">
            <?php while ($related_query->have_posts()) : $related_query->the_post(); ?>
              <li class="archive__item">
                <a href="<?php the_permalink(); ?>">
                  <div class="archive__item__wrapper">
                    <div class="thumbnail">
                      <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail(''); ?>
                      <?php else : ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/no-image.png" alt="">
                      <?php endif; ?>
                    </div>
                    <p class="title bold mt-12 line-height-15"><?php the_title(); ?></p>
                  </div>
                </a>
              </li>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
          </ul>
          <div class="pc-none center">
            <a class="more_btn mt-60" href="<?php echo esc_url($last_link['url']); ?>">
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
