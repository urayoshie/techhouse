<?php
// Case投稿の一覧カード（アイキャッチ・タイトル・横線・3次カテゴリー・2次カテゴリー）
// ループの中で get_template_part('template-parts/case/card') として使う（表示中の投稿のカードを出力）

// 3次カテゴリー（サービス）：1つのみ
$service_terms = get_the_terms(get_the_ID(), 'case_service');
$service_name  = (!empty($service_terms) && !is_wp_error($service_terms)) ? $service_terms[0]->name : '';

// 2次カテゴリー（機能・領域）：複数。管理画面で作成した順（functions.php の get_case_function_names()）
$function_names = get_case_function_names(get_the_ID());
?>
<li class="archive__item case-card">
  <a href="<?php the_permalink(); ?>">
    <div class="archive__item__wrapper">
      <!-- サムネイル -->
      <div class="thumbnail">
        <?php if (has_post_thumbnail()) : ?>
          <?php the_post_thumbnail(''); ?>
        <?php else : ?>
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/no-image.png" alt="">
        <?php endif; ?>
      </div>

      <!-- タイトル -->
      <p class="title bold mt-12 line-height-15"><?php the_title(); ?></p>

      <!-- カテゴリー（横線の下に 3次 → 2次 の順で表示） -->
      <?php if ($service_name !== '' || !empty($function_names)) : ?>
        <div class="case-card__terms mt-8">
          <?php if ($service_name !== '') : ?>
            <p class="case-card__service medium"><?php echo esc_html($service_name); ?></p>
          <?php endif; ?>
          <?php if (!empty($function_names)) : ?>
            <p class="case-card__function medium"><?php echo esc_html(implode(', ', $function_names)); ?></p>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </a>
</li>
