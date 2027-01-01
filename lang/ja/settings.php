<?php
/**
 * Japanese settings strings for the Bootstrap 6 template.
 *
 * @license Apache-2.0
 */

$lang['_appearance']                = '外観・テーマ';
$lang['stylePreset']                = '全体デザインプリセット';
$lang['stylePreset_o_modern']       = 'モダン（クリーンなドキュメント）';
$lang['stylePreset_o_minimal']      = 'ミニマル（繊細なニュートラル）';
$lang['stylePreset_o_editorial']    = 'エディトリアル（暖色紙面＋セリフ見出し）';
$lang['stylePreset_o_flatly']       = 'Flatly（スレートネイビーヘッダー）';
$lang['stylePreset_o_classic']      = 'クラシック（淡色背景キャンバス）';

$lang['accentColor']                = 'アクセントカラー（OKLCH ベース・ライト／ダーク自動最適化）';
$lang['accentColor_o_indigo']       = 'インディゴ';
$lang['accentColor_o_blue']         = 'ブルー';
$lang['accentColor_o_teal']         = 'ティール';
$lang['accentColor_o_emerald']      = 'エメラルド';
$lang['accentColor_o_violet']       = 'バイオレット';
$lang['accentColor_o_amber']        = 'アンバー';
$lang['accentColor_o_rose']         = 'ローズ';
$lang['accentColor_o_slate']        = 'スレート（モノクロ）';

$lang['customAccentColor']          = 'カスタムブランドカラー（任意の CSS 色: #18bc9c や oklch(...) を指定すると accentColor を上書き）';
$lang['defaultColorMode']           = '未設定時のデフォルトカラーモード';
$lang['defaultColorMode_o_auto']    = 'システム設定に連動（自動）';
$lang['defaultColorMode_o_light']   = 'ライト';
$lang['defaultColorMode_o_dark']    = 'ダーク';

$lang['showColorModeSwitcher']      = 'ヘッダーにライト／ダーク／システム切替ボタンを表示';

$lang['borderRadius']               = '角丸スタイル';
$lang['borderRadius_o_sharp']       = 'シャープ';
$lang['borderRadius_o_default']     = '標準';
$lang['borderRadius_o_rounded']     = '丸みあり';
$lang['borderRadius_o_pill']        = 'ピル（大きめの丸み）';

$lang['fontFamily']                 = 'フォントセット';
$lang['fontFamily_o_sans']          = 'モダンサンセリフ（Inter / Noto Sans）';
$lang['fontFamily_o_system']        = 'システム標準 UI';
$lang['fontFamily_o_serif']         = '見出しセリフ体';
$lang['fontFamily_o_mono']          = '等幅フォント';

$lang['fontSize']                   = '本文の基準文字サイズ';
$lang['fontSize_o_compact']         = 'コンパクト';
$lang['fontSize_o_default']         = '標準';
$lang['fontSize_o_comfortable']     = 'ゆったり';

$lang['_navbar']                    = 'ヘッダー・ナビゲーション';
$lang['brandLogoMode']              = 'ヘッダー左上のブランドロゴ表示モード';
$lang['brandLogoMode_o_wiki']       = 'DokuWiki 標準ロゴ';
$lang['brandLogoMode_o_image']      = 'カスタム画像（brandLogoImage を使用）';
$lang['brandLogoMode_o_icon']       = 'アイコン指定（brandLogoIcon を使用）';
$lang['brandLogoMode_o_none']       = '非表示（サイトタイトルのみ）';
$lang['brandLogoImage']             = 'brandLogoMode が「カスタム画像」のときに表示するメディア ID または URL（.svg / .png / .webp / .jpg / .gif / .avif 対応、例: :wiki:logo.svg や https://...）';
$lang['brandLogoIcon']              = 'brandLogoMode が「アイコン指定」のときに表示するアイコン';
$lang['brandLogoIcon_o_book']       = 'ブック（Book）';
$lang['brandLogoIcon_o_journal-text'] = 'ノート（Journal）';
$lang['brandLogoIcon_o_house']      = 'ホーム（House）';
$lang['brandLogoIcon_o_compass']    = 'コンパス（Compass）';
$lang['brandLogoIcon_o_globe']      = '地球（Globe）';
$lang['brandLogoIcon_o_layers']     = 'レイヤー（Layers）';
$lang['brandLogoIcon_o_code-slash'] = 'コード（Code）';
$lang['brandLogoIcon_o_terminal']   = 'ターミナル（Terminal）';
$lang['brandLogoIcon_o_shield-check'] = 'シールド（Shield）';
$lang['brandLogoIcon_o_bookmark']   = 'ブックマーク（Bookmark）';
$lang['brandLogoIcon_o_star']       = 'スター（Star）';
$lang['brandLogoIcon_o_gear']       = 'ギア（Gear）';
$lang['navbarPosition']             = 'ヘッダーの配置';
$lang['navbarPosition_o_sticky']    = '上部追従（Sticky）';
$lang['navbarPosition_o_fixed']     = '上部固定（Fixed）';
$lang['navbarPosition_o_static']    = '通常配置（Static）';

$lang['navbarStyle']                = 'ヘッダー配色';
$lang['navbarStyle_o_surface']      = 'サーフェス（プリセット連動）';
$lang['navbarStyle_o_dark']         = '常時ダーク';
$lang['navbarStyle_o_accent']       = 'アクセントカラー';
$lang['navbarStyle_o_transparent']  = '透過（背景なし）';

$lang['navbarTranslucent']          = 'ヘッダーにすりガラス透過ブラー効果を適用';
$lang['navbarPage']                 = 'ヘッダーに表示するトップナビ用 Wiki ページ名（例: navbar、ページが存在する場合に表示）';

$lang['searchStyle']                = '検索 UI スタイル';
$lang['searchStyle_o_dialog']       = 'コマンドダイアログ（Ctrl+K）';
$lang['searchStyle_o_inline']       = 'ヘッダー内入力欄';
$lang['searchStyle_o_none']         = '非表示';

$lang['showSearchForm']             = '検索機能の表示条件';
$lang['showSearchForm_o_always']    = '常に表示';
$lang['showSearchForm_o_logged']    = 'ログインユーザーのみ';
$lang['showSearchForm_o_never']     = '非表示';

$lang['showSiteTools']              = 'サイトツールメニューの表示条件';
$lang['showSiteTools_o_always']     = '常に表示';
$lang['showSiteTools_o_logged']     = 'ログインユーザーのみ';
$lang['showSiteTools_o_never']      = '非表示';
$lang['showNavbarEditAction']       = 'ヘッダーのサイトツール横にプライマリページ操作（編集／ページ表示）ボタンを表示';
$lang['showAddNewPage']             = 'ヘッダーに新規ページ作成ドロップダウンを表示（addnewpage プラグインが必要）';
$lang['showAddNewPage_o_always']    = '常に表示';
$lang['showAddNewPage_o_logged']    = 'ログインユーザーのみ';
$lang['showAddNewPage_o_never']     = '非表示';

$lang['homePageURL']                = 'ロゴ／サイトタイトルのカスタムリンク先 URL（空欄時は Wiki トップ）';
$lang['hideLoginLink']              = '未ログイン時のログインボタンを非表示にする';

$lang['_layout']                    = 'レイアウト・サイドバー・目次';
$lang['containerWidth']             = 'サイト全体の最大幅';
$lang['containerWidth_o_standard']  = '標準（1320px）';
$lang['containerWidth_o_wide']      = 'ワイド（1536px）';
$lang['containerWidth_o_fluid']     = 'フルワイド（100%）';

$lang['contentSurface']             = '記事エリアの質感';
$lang['contentSurface_o_clean']     = 'クリーン（シームレス）';
$lang['contentSurface_o_card']      = 'カード（立体枠）';
$lang['contentSurface_o_bordered']  = '枠線（フラット枠）';

$lang['readingWidth']               = '記事本文の最大行幅';
$lang['readingWidth_o_optimal']     = '読みやすい幅（76ch）';
$lang['readingWidth_o_wide']        = '広め（96ch）';
$lang['readingWidth_o_full']        = '全幅（100%）';

$lang['tableWidth']                 = 'テーブルの横幅';
$lang['tableWidth_o_full']          = '全幅（100%）';
$lang['tableWidth_o_auto']          = '内容に合わせて自動調整（Auto）';

$lang['sidebarPosition']            = 'サイドバーの配置位置';
$lang['sidebarPosition_o_left']     = '左のみ';
$lang['sidebarPosition_o_right']    = '右のみ';
$lang['sidebarPosition_o_both']     = '左右両方';
$lang['sidebarPosition_o_none']     = '非表示';

$lang['sidebarStyle']               = 'サイドバーの見た目';
$lang['sidebarStyle_o_rail']        = '縦レール（淡色背景）';
$lang['sidebarStyle_o_minimal']     = 'ミニマル（背景なし）';
$lang['sidebarStyle_o_card']        = 'カード枠';

$lang['rightSidebar']               = '右サイドバーとして読み込むページ名';
$lang['sidebarSticky']              = 'デスクトップ表示時にサイドバーをスクロール追従（sticky）にする';
$lang['sidebarCollapsible']         = 'デスクトップ表示時にサイドバーの折りたたみ（非表示／再表示）を許可';

$lang['tocLayout']                  = '目次（TOC）のレイアウト';
$lang['tocLayout_o_aside']          = '右カラム追従';
$lang['tocLayout_o_inline']         = '本文先頭アコーディオン';
$lang['tocLayout_o_none']           = '非表示';
$lang['tocCollapsible']             = 'デスクトップ表示時に右側目次の折りたたみ（非表示／再表示）を許可';

$lang['_content']                   = '記事・ページツール';
$lang['pageToolsStyle']             = 'ページアクション表示形式';
$lang['pageToolsStyle_o_compact']   = 'コンパクト（編集＋「…」メニュー）';
$lang['pageToolsStyle_o_toolbar']   = '展開ツールバー';
$lang['pageToolsStyle_o_none']      = '非表示';

$lang['showPageTools']              = 'ページアクションの表示条件';
$lang['showPageTools_o_always']     = '常に表示';
$lang['showPageTools_o_logged']     = 'ログインユーザーのみ';
$lang['showPageTools_o_never']      = '非表示';

$lang['showBreadcrumbs']            = '記事見出し上部にパンくずリストを表示';
$lang['showPageId']                 = 'ページ ID バッジを表示';
$lang['showPageInfo']               = '記事下部に最終更新日時・編集者などのメタ情報を表示';
$lang['showPageIcons']              = 'パーマリンクコピー・印刷・RSS などのユーティリティ操作を含める';
$lang['showHeadingAnchors']         = '見出しホバー時にアンカーリンク（#）を表示';
$lang['showBackToTop']              = 'スクロール時に「先頭へ戻る」ボタンを表示';

$lang['_footer']                    = 'フッター';
$lang['footerLayout']               = 'フッター表示形式';
$lang['footerLayout_o_detailed']    = '詳細（ライセンス＋バッジ）';
$lang['footerLayout_o_minimal']     = 'ミニマル';
$lang['footerLayout_o_none']        = '非表示';

$lang['footerText']                 = 'フッターに表示する任意のコピーライトや説明文';
$lang['showBadges']                 = 'フッターに DokuWiki / Bootstrap 6 バッジを表示';
