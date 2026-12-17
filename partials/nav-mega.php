<?php
/**
 * Header megamenu (Exam Coaching, Research).
 *
 * Desktop: a full-width "view all" card on top, then categories on the left; the hovered
 * (or keyboard-focused) category shows its pages in the middle, and the right-hand panel
 * describes whatever was hovered / focused last: the "view all" card (also the default,
 * nothing is highlighted when the menu opens), a category card, or one of its pages.
 * Category switching is pure CSS (see the "Megamenu" block in
 * assets/usmle-design-system/styles.css); js/nav-flyouts.js centres the panel, picks the
 * default category, and swaps the page descriptions.
 *
 * Mobile drawer (js/mobile-nav.js): it reads only the .msp-nav__dd-link elements, in DOM
 * order, so the "view all" link comes first and the category pages follow in one list
 * (a page listed under several categories appears once). A link's data-mob-name, if set,
 * replaces its visible name there.
 *
 * $cfg = [
 *   'all'  => ['href', 'name', 'meta', 'icon', 'mob' => name shown in the drawer,   // href etc. are optional: without
 *              // an href there is no "view all" card (and no drawer entry), only the overview description below
 *              'head', 'text' => the overview description, shown by default and while this card is hovered],
 *   'cats' => [ [
 *       'name', 'sub', 'icon',        // the card on the left
 *       'head', 'text',               // the description shown while the card is hovered
 *       'pages' => [ [href, name, meta, head, text], ... ],   // head/text: the right-hand description
 *   ], ... ],
 * ]
 */
if (!function_exists('usmlewise_nav_mega')) {
    function usmlewise_nav_mega(array $cfg): void
    {
        $h = static fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
        $all = $cfg['all'];
        ?>
        <div class="msp-nav__dropdown msp-nav__dropdown--mega">
          <?php if (!empty($all['href'])): ?>
          <a href="<?= $h($all['href']) ?>" class="msp-nav__dd-link msp-nav__dd-link--all" data-mob-name="<?= $h($all['mob']) ?>">
            <i data-lucide="<?= $h($all['icon']) ?>" width="20" height="20" class="msp-mega__icon"></i>
            <span class="msp-nav__dd-text">
              <span class="msp-nav__dd-name"><?= $h($all['name']) ?></span>
              <span class="msp-nav__dd-meta"><?= $h($all['meta']) ?></span>
            </span>
            <i data-lucide="arrow-up-right" width="18" height="18" class="msp-nav__dd-all-arrow"></i>
          </a>
          <?php endif; ?>
          <?php /* --mega-rows: the longest page list, so the panel is tall enough for it (see .msp-mega in styles.css). */ ?>
          <div class="msp-mega" style="--mega-rows: <?= max(array_map(static fn(array $c): int => count($c['pages']), $cfg['cats'])) ?>">
            <?php foreach ($cfg['cats'] as $i => $cat): ?>
            <div class="msp-mega__cat">
              <button type="button" class="msp-mega__trigger">
                <i data-lucide="<?= $h($cat['icon']) ?>" width="20" height="20" class="msp-mega__icon"></i>
                <span class="msp-mega__trigger-text">
                  <span class="msp-mega__trigger-name"><?= $h($cat['name']) ?></span>
                  <span class="msp-mega__trigger-sub"><?= $h($cat['sub']) ?></span>
                </span>
              </button>
              <div class="msp-mega__pane">
                <div class="msp-mega__pages">
                  <?php foreach ($cat['pages'] as $page): ?>
                  <a href="<?= $h($page[0]) ?>" class="msp-nav__dd-link">
                    <span class="msp-nav__dd-text">
                      <span class="msp-nav__dd-name"><?= $h($page[1]) ?></span>
                      <span class="msp-nav__dd-meta"><?= $h($page[2]) ?></span>
                    </span>
                    <i data-lucide="arrow-up-right" width="16" height="16" class="msp-mega__out"></i>
                  </a>
                  <?php endforeach; ?>
                </div>
                <?php /* Descriptions: the category's first, then one per page in the same order as the links. js/nav-flyouts.js shows whichever was hovered / focused last (the category card or a page link). The category's shows by default and if JS is off. */ ?>
                <aside class="msp-mega__aside">
                  <div class="msp-mega__detail is-active">
                    <p class="msp-mega__aside-head"><?= $h($cat['head']) ?></p>
                    <p class="msp-mega__aside-text"><?= $h($cat['text']) ?></p>
                  </div>
                  <?php foreach ($cat['pages'] as $page): ?>
                  <div class="msp-mega__detail">
                    <p class="msp-mega__aside-head"><?= $h($page[3]) ?></p>
                    <p class="msp-mega__aside-text"><?= $h($page[4]) ?></p>
                  </div>
                  <?php endforeach; ?>
                </aside>
              </div>
            </div>
            <?php endforeach; ?>
            <?php /* Overview: shown until a category is hovered or focused, and while the "view all" card is hovered. */ ?>
            <div class="msp-mega__pane msp-mega__pane--all">
              <p class="msp-mega__hint">Choose a category to see its pages</p>
              <aside class="msp-mega__aside">
                <div class="msp-mega__detail is-active">
                  <p class="msp-mega__aside-head"><?= $h($all['head']) ?></p>
                  <p class="msp-mega__aside-text"><?= $h($all['text']) ?></p>
                </div>
              </aside>
            </div>
          </div>
        </div>
        <?php
    }
}
