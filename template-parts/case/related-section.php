<?php
// Case 以外のページに表示する「事例」セクション（指定したカテゴリーが付いた Case 記事の最新4件）
// 呼び出し例（PennyShot Club のページ：template-parts/pennyshot/case.php）：
//   get_template_part('template-parts/case/related-section', null, array(
//     'taxonomy' => 'case_service',   // 絞り込むカテゴリーの種類（3次：case_service、2次：case_function）
//     'slug'     => 'pennyshot-club', // カテゴリーのスラッグ
//     'more_url' => '…',              // 「もっと見る」の移動先（Case の1次一覧の絞り込み状態など）
//     'show_empty' => true,           // 省略可。true のときは記事が1件もなくても見出しだけ表示する
//   ));
// ・記事が1件もないときは、セクションごと表示しない（ページの index・noindex は変えない）
//   ただし 'show_empty' => true のときは見出し（事例）だけ表示する（/service/pennyshot-club/case/ など、事例だけのページ用）
// ・カードは Case の一覧と同じ（template-parts/case/card.php）。記事は同じタブで開く
// ・今後、ほかの3次・2次の画面に表示するときも、このパーツを値を変えて呼び出す
$related_taxonomy = isset($args['taxonomy']) ? $args['taxonomy'] : '';
$related_slug     = isset($args['slug']) ? $args['slug'] : '';
$related_more_url = isset($args['more_url']) ? $args['more_url'] : '';
$related_show_empty = !empty($args['show_empty']);
if ($related_taxonomy === '' || $related_slug === '' || $related_more_url === '') return; // 値が足りないときは何も表示しない

$related_case_query = new WP_Query(array(
  'post_type'      => 'case_post',
  'posts_per_page' => 4,
  'no_found_rows'  => true,
  'tax_query'      => array(
    array(
      'taxonomy' => $related_taxonomy,
      'field'    => 'slug',
      'terms'    => $related_slug,
    ),
  ),
));
?>
<?php if ($related_case_query->have_posts() || $related_show_empty) : ?>
  <section class="section-archive section case-related">
    <div class="inner">
      <h2 class="bold text-center line-height-1">事例</h2>

      <?php if ($related_case_query->have_posts()) : ?>
      <ul class="archive__list mt-60">
        <?php while ($related_case_query->have_posts()) : $related_case_query->the_post(); ?>
          <?php get_template_part('template-parts/case/card'); ?>
        <?php endwhile; ?>
        <?php wp_reset_postdata(); ?>
      </ul>

      <div class="mt-60 text-center">
        <a class="case-related__more" href="<?php echo esc_url($related_more_url); ?>">
          <p class="medium">もっと見る</p>
        </a>
      </div>
      <?php endif; ?>
    </div>
  </section>
<?php endif; ?>
