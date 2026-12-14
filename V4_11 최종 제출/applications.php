<?php
function cleanText($text = "") {
  $safe = str_replace("&", "&amp;", $text);
  $safe = str_replace("<", "&lt;", $safe);
  $safe = str_replace(">", "&gt;", $safe);
  $safe = str_replace('"', "&quot;", $safe);
  return $safe;
}

function formatMultiline($text = "") {
  $escaped = cleanText($text);
  $escaped = str_replace("\r\n", "<br>", $escaped);
  $escaped = str_replace("\n", "<br>", $escaped);
  return $escaped;
}

function getFormValue($source, $targetKey, $defaultValue = "") {
  foreach ($source as $key => $value) {
    if ($key == $targetKey) {
      return $value;
    }
  }
  return $defaultValue;
}

function isBlankText($text) {
  $withoutSpaces = str_replace(" ", "", $text);
  if (strlen($withoutSpaces) == 0) {
    return true;
  }
  return false;
}

$houses = [
  "Gryffindor" => [
    "ko" => "그리핀도르",
    "image" => "./assets/images/griffindor.jpg",
    "badge_class" => "house-badge-gryffindor"
  ],
  "Slytherin" => [
    "ko" => "슬리데린",
    "image" => "./assets/images/slytherin.jpg",
    "badge_class" => "house-badge-slytherin"
  ],
  "Hufflepuff" => [
    "ko" => "후플푸프",
    "image" => "./assets/images/hufflepuff.jpg",
    "badge_class" => "house-badge-hufflepuff"
  ],
  "Ravenclaw" => [
    "ko" => "래번클로",
    "image" => "./assets/images/ravenclaw.jpg",
    "badge_class" => "house-badge-ravenclaw"
  ]
];

$applications = [
  [
    "name" => "이지원",
    "email" => "jiwon.wizard@hufs.ac.kr",
    "house1" => "Ravenclaw"
  ],
  [
    "name" => "박민준",
    "email" => "minjun.seeker@gmail.com",
    "house1" => "Slytherin"
  ],
  [
    "name" => "최서윤",
    "email" => "seoyoon.butter@naver.com",
    "house1" => "Hufflepuff"
  ],
  [
    "name" => "정현우",
    "email" => "hyunwoo.auror@hufs.ac.kr",
    "house1" => "Gryffindor"
  ]
];

$hasCustomApplicant = false;
$customApplicant = [];
$customNameInput = getFormValue($_POST, "custom_name", "");
$customEmailInput = getFormValue($_POST, "custom_email", "");

if (!isBlankText($customNameInput) && !isBlankText($customEmailInput)) {
  $hasCustomApplicant = true;
  $customApplicant = [
    "name" => $customNameInput,
    "email" => $customEmailInput,
    "tel" => getFormValue($_POST, "custom_tel", ""),
    "major" => getFormValue($_POST, "custom_major", "미입력"),
    "interview_date" => getFormValue($_POST, "custom_date", "추후 협의"),
    "interview_time" => getFormValue($_POST, "custom_time", ""),
    "message" => getFormValue($_POST, "custom_message", ""),
    "house1" => getFormValue($_POST, "custom_house1", "Gryffindor"),
    "house2" => getFormValue($_POST, "custom_house2", "Gryffindor"),
    "created_at" => getFormValue($_POST, "custom_created", date("Y-m-d H:i:s"))
  ];
  $applications[] = $customApplicant;
}

$noticeMessage = "";
$noticeClass = "success";
$foundApplication = [];
$hasFoundApplication = false;

if (count($_POST) > 0) {
  $postAction = getFormValue($_POST, "action", "");

  if ($postAction == "open_from_submit" && $hasCustomApplicant) {
    $foundApplication = $customApplicant;
    $hasFoundApplication = true;
  } elseif (($postAction == "update_schedule" || $postAction == "cancel_application") && $hasCustomApplicant) {
    $lastIndex = count($applications) - 1;

    if ($postAction == "update_schedule") {
      $newDate = getFormValue($_POST, "interview_date", "");
      $newTime = getFormValue($_POST, "interview_time", "");
      if (isBlankText($newDate)) {
        $newDate = "추후 협의";
      }

      $applications[$lastIndex]["interview_date"] = $newDate;
      $applications[$lastIndex]["interview_time"] = $newTime;
      $customApplicant["interview_date"] = $newDate;
      $customApplicant["interview_time"] = $newTime;

      $foundApplication = $customApplicant;
      $hasFoundApplication = true;
      $noticeMessage = "✅ 면접 희망 일시가 성공적으로 변경되었습니다.";
      $noticeClass = "success";
    } elseif ($postAction == "cancel_application") {
      array_splice($applications, $lastIndex, 1);
      $hasCustomApplicant = false;
      $hasFoundApplication = false;
      $noticeMessage = "🗑️ 지원서 접수가 취소되었습니다.";
      $noticeClass = "success";
    }
  }
}

$houseCounts = [
  "Gryffindor" => 0,
  "Slytherin" => 0,
  "Hufflepuff" => 0,
  "Ravenclaw" => 0
];

foreach ($applications as $app) {
  $h1 = $app["house1"];
  foreach ($houseCounts as $hKey => $hVal) {
    if ($hKey == $h1) {
      $houseCounts[$hKey]++;
    }
  }
}

$totalApplicants = sizeof($applications);
?>
<!doctype html>
<html lang="ko">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>면접 일정 수정 및 기숙사별 지원 현황 | Mischief</title>
    <link rel="stylesheet" href="styles.css" />
    <link rel="icon" type="image/png" href="./assets/images/mischief_blue.png" />
  </head>
  <body id="container">
    <header>
      <div class="header-image">
        <a href="index.html">
          <img
            src="./assets/images/mischief_blue.png"
            alt="미스치프 동아리 마크"
            width="300"
            height="300"
          />
        </a>
      </div>

      <div class="header-contents">
        <h1><a href="index.html" class="header-home-link">Mischief</a></h1>
        <p>한국외국어대학교 중앙 해리포터 덕질 동아리</p>
        <p>
          For everyone who once dreamed of receiving a Hogwarts admission letter
          <br />
          호그와트 입학통지서를 받고싶었던 여러분에게
        </p>
      </div>

      <div class="header-widgets">
        <div class="live-clock-box">
          🕰️ 현재 시각: <span id="subpage-clock"><?php echo date("H:i:s"); ?></span>
        </div>
        <button type="button" id="subpage-theme-btn" class="magic-btn gold-btn">
          🌙 야간 모드 설정
        </button>
      </div>
    </header>

    <nav class="navi">
      <a href="index.html#about">About our Club</a>
      <a href="index.html#activities">Activities &amp; Events</a>
      <a href="index.html#benefits">Member Benefits</a>
      <a href="index.html#rules">Rules &amp; Fun Facts</a>
      <a href="index.html#exchange">Intercollegiate Club Exchange</a>
      <a href="index.html#organization">Organization</a>
      <a href="index.html#apply">Membership Application</a>
      <a href="index.html#faq">FAQ</a>
      <a href="applications.php" class="nav-php-link active">🏰 기숙사별 지원 현황</a>
    </nav>

    <main class="php-page-main">
      <section class="php-container">
        <div class="php-page-heading">
          <h2>🏰 기숙사별 지원 현황 및 면접 일정 관리</h2>
          <p>기숙사별 1지망 지원 현황을 확인하고, 방금 접수한 지원서의 면접 희망 일시를 변경하거나 취소할 수 있습니다.</p>
        </div>

        <?php if (!isBlankText($noticeMessage)) { ?>
          <div class="form-feedback <?php echo cleanText($noticeClass); ?> php-flash-box">
            <?php echo cleanText($noticeMessage); ?>
          </div>
        <?php } ?>

        <?php if ($hasFoundApplication) {
          $dateInputValue = "";
          if (strlen($foundApplication["interview_date"]) == 10 && strpos($foundApplication["interview_date"], "-") !== false) {
            $dateInputValue = $foundApplication["interview_date"];
          }
        ?>
          <div class="magic-panel">
            <h3>📜 접수된 내 입학 지원서</h3>
            <p class="panel-subtext">접수일시: <?php echo cleanText($foundApplication["created_at"]); ?></p>

            <div class="letter-details-grid">
              <div class="letter-detail-item">
                <strong>이름 / 전공</strong>
                <span><?php echo cleanText($foundApplication["name"] . " (" . $foundApplication["major"] . ")"); ?></span>
              </div>
              <div class="letter-detail-item">
                <strong>연락처 / 이메일</strong>
                <span><?php echo cleanText($foundApplication["tel"] . " / " . $foundApplication["email"]); ?></span>
              </div>
              <div class="letter-detail-item">
                <strong>희망 기숙사</strong>
                <span><?php echo cleanText("1지망 " . $foundApplication["house1"] . " · 2지망 " . $foundApplication["house2"]); ?></span>
              </div>
              <div class="letter-detail-item">
                <strong>현재 면접 희망 일시</strong>
                <span>
                  <?php echo cleanText($foundApplication["interview_date"] . " " . $foundApplication["interview_time"]); ?>
                </span>
              </div>
            </div>

            <div class="letter-motivation-box">
              <strong>자기소개 및 지원동기</strong>
              <p><?php echo formatMultiline($foundApplication["message"]); ?></p>
            </div>

            <div class="schedule-manage-box">
              <h4>🗓️ 면접 희망 일시 변경 / 지원 취소</h4>
              <form method="post" action="applications.php" class="inline-form-row">
                <input type="hidden" name="custom_name" value="<?php echo cleanText($customApplicant["name"]); ?>" />
                <input type="hidden" name="custom_email" value="<?php echo cleanText($customApplicant["email"]); ?>" />
                <input type="hidden" name="custom_tel" value="<?php echo cleanText($customApplicant["tel"]); ?>" />
                <input type="hidden" name="custom_major" value="<?php echo cleanText($customApplicant["major"]); ?>" />
                <input type="hidden" name="custom_date" value="<?php echo cleanText($customApplicant["interview_date"]); ?>" />
                <input type="hidden" name="custom_time" value="<?php echo cleanText($customApplicant["interview_time"]); ?>" />
                <input type="hidden" name="custom_message" value="<?php echo cleanText($customApplicant["message"]); ?>" />
                <input type="hidden" name="custom_house1" value="<?php echo cleanText($customApplicant["house1"]); ?>" />
                <input type="hidden" name="custom_house2" value="<?php echo cleanText($customApplicant["house2"]); ?>" />
                <input type="hidden" name="custom_created" value="<?php echo cleanText($customApplicant["created_at"]); ?>" />

                <input
                  type="date"
                  name="interview_date"
                  class="magic-input"
                  value="<?php echo cleanText($dateInputValue); ?>"
                />
                <input
                  type="time"
                  name="interview_time"
                  class="magic-input"
                  value="<?php echo cleanText($foundApplication["interview_time"]); ?>"
                />
                <button type="submit" name="action" value="update_schedule" class="magic-btn">
                  면접 일정 변경
                </button>
                <button
                  type="submit"
                  name="action"
                  value="cancel_application"
                  class="magic-btn danger-btn"
                  onclick="return confirm('정말로 지원서 접수를 취소하시겠습니까?');"
                >
                  지원 취소
                </button>
              </form>
            </div>
          </div>
        <?php } ?>

        <div class="magic-panel">
          <h3>🏰 기숙사별 1지망 지원 현황 (총 <?php echo $totalApplicants; ?>명 접수)</h3>
          <div class="house-stats-grid">
            <?php
            foreach ($houses as $houseKey => $houseMeta) {
              $count = $houseCounts[$houseKey];
              $percent = 0;
              if ($totalApplicants > 0) {
                $scaled = $count * 100;
                $remainder = $scaled % $totalApplicants;
                $percent = ($scaled - $remainder) / $totalApplicants;
              }
            ?>
              <div class="house-stat-card">
                <div class="house-stat-top">
                  <img src="<?php echo cleanText($houseMeta["image"]); ?>" alt="<?php echo cleanText($houseKey); ?>" />
                  <div>
                    <strong><?php echo cleanText($houseKey . " (" . $houseMeta["ko"] . ")"); ?></strong>
                    <span class="house-stat-count"><?php echo $count; ?>명 (<?php echo $percent; ?>%)</span>
                  </div>
                </div>
                <div class="stat-bar-track">
                  <div class="stat-bar-fill <?php echo cleanText($houseMeta["badge_class"]); ?>" style="width: <?php echo $percent; ?>%"></div>
                </div>
              </div>
            <?php } ?>
          </div>

          <div class="php-action-row">
            <a href="index.html#apply" class="magic-btn gold-btn link-btn">🦉 신규 입학 지원서 작성하기</a>
            <a href="index.html" class="magic-btn link-btn">🏠 메인 페이지로 이동</a>
          </div>
        </div>
      </section>
    </main>

    <footer>
      <div class="footer-header">
        <p>Author | Yewon, ELLT, HUFS.</p>
      </div>

      <div class="footer-contents">
        <div class="footer-contents-text">
          <p>
            Club Room | 한국외국어대학교 학생회관 동아리방 (매주 금요일 18:00 정기모임) <br />
            TEL | 010-1234-1234 <br />
            <a href="mailto:y230n@gmail.com">Email: y230n@gmail.com</a>
          </p>
          <p>
            Copyright &copy; Mischief, Kim Yewon of ELLT, HUFS
            <br />
            All Rights Reserved.
          </p>
        </div>
      </div>

      <div class="footer-imageLink">
        <a
          href="https://www.hufs.ac.kr/"
          target="_blank"
          class="footer-link-card"
          title="한국외국어대학교 공식 홈페이지"
        >
          <img src="./assets/images/hufs.jpg" alt="HUFS 본교" />
          <span>HUFS 본교</span>
        </a>
        <a
          href="https://www.harrypotter.com/"
          target="_blank"
          class="footer-link-card"
          title="Harry Potter Official Website"
        >
          <img src="./assets/images/Hogwarts_Mark.png" alt="Harry Potter Official" />
          <span>HP Official</span>
        </a>
      </div>

      <div class="footer-contents-sitemap">
        <h4>Sitemap</h4>
        <div>
          <div class="footer-contents-sitemap-texts">
            <a href="index.html#about">About our Club</a>
            <a href="index.html#activities">Activities &amp; Events</a>
            <a href="index.html#benefits">Member Benefits</a>
            <a href="index.html#exchange">Intercollegiate Club Exchange</a>
            <a href="index.html#organization">Organization</a>
            <a href="index.html#rules">Rules &amp; Fun Facts</a>
            <a href="index.html#apply">Membership Application</a>
            <a href="index.html#faq">FAQ</a>
            <a href="applications.php">기숙사별 지원 현황</a>
          </div>
          <div class="footer-contents-sitemap-top">
            <a href="#container">Back to Top</a>
          </div>
        </div>
      </div>
    </footer>

    <script>
      const subBody = document.getElementById("container");
      const subThemeBtn = document.getElementById("subpage-theme-btn");
      const subClock = document.getElementById("subpage-clock");
      let subDark = false;

      subThemeBtn.addEventListener("click", function () {
        subDark = !subDark;
        if (subDark) {
          subBody.style.backgroundColor = "#0d0712";
          subBody.classList.add("dark-theme");
          subThemeBtn.textContent = "☀️ 밝은 모드 설정";
        } else {
          subBody.style.backgroundColor = "rgb(255, 237, 221)";
          subBody.classList.remove("dark-theme");
          subThemeBtn.textContent = "🌙 야간 모드 설정";
        }
      });

      setInterval(function () {
        subClock.textContent = new Date().toLocaleTimeString("ko-KR");
      }, 1000);
    </script>
  </body>
</html>
