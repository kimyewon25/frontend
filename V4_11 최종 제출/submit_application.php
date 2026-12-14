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

function isValidEmail($email) {
  $atPos = strpos($email, "@");
  $dotPos = strpos($email, ".");
  $spacePos = strpos($email, " ");

  if ($spacePos !== false) {
    return false;
  }
  if ($atPos === false || $dotPos === false) {
    return false;
  }
  if ($atPos < 1 || $dotPos >= strlen($email) - 1) {
    return false;
  }

  $afterAt = substr($email, $atPos + 1);
  $dotAfterAt = strpos($afterAt, ".");
  if ($dotAfterAt === false || $dotAfterAt < 1) {
    return false;
  }

  return true;
}

function getHouseInfo($houseName = "Gryffindor") {
  switch ($houseName) {
    case "Gryffindor":
      return [
        "ko" => "그리핀도르",
        "image" => "./assets/images/griffindor.jpg",
        "traits" => "용기 · 대담함 · 기사도 정신"
      ];
    case "Slytherin":
      return [
        "ko" => "슬리데린",
        "image" => "./assets/images/slytherin.jpg",
        "traits" => "야망 · 지략 · 리더십"
      ];
    case "Hufflepuff":
      return [
        "ko" => "후플푸프",
        "image" => "./assets/images/hufflepuff.jpg",
        "traits" => "성실 · 배려 · 공정함"
      ];
    case "Ravenclaw":
      return [
        "ko" => "래번클로",
        "image" => "./assets/images/ravenclaw.jpg",
        "traits" => "지혜 · 창의성 · 탐구심"
      ];
    default:
      return [
        "ko" => "그리핀도르",
        "image" => "./assets/images/griffindor.jpg",
        "traits" => "용기 · 대담함 · 기사도 정신"
      ];
  }
}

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

$hasPostData = false;
if (count($_POST) > 0) {
  $hasPostData = true;
}

$errors = [];
$createdApplication = [];

if ($hasPostData) {
  $name = getFormValue($_POST, "fname", "");
  $email = getFormValue($_POST, "fmail", "");
  $tel = getFormValue($_POST, "ftel", "");
  $major = getFormValue($_POST, "fmajor", "");
  $interviewDate = getFormValue($_POST, "fdate", "");
  $interviewTime = getFormValue($_POST, "ftime", "");
  $message = getFormValue($_POST, "fmessage", "");
  $house1 = getFormValue($_POST, "fhouse1", "Gryffindor");
  $house2 = getFormValue($_POST, "fhouse2", "Gryffindor");

  if (isBlankText($name)) {
    $errors[] = "지원자 이름을 입력해 주세요.";
  }

  if (isBlankText($email)) {
    $errors[] = "이메일 주소를 입력해 주세요.";
  } elseif (!isValidEmail($email)) {
    $errors[] = "올바른 이메일 형식으로 입력해 주세요.";
  }

  if (isBlankText($tel)) {
    $errors[] = "연락처를 입력해 주세요.";
  }

  $validHouses = ["Gryffindor", "Slytherin", "Hufflepuff", "Ravenclaw"];
  $house1Valid = false;
  $house2Valid = false;
  foreach ($validHouses as $vh) {
    if ($vh == $house1) {
      $house1Valid = true;
    }
    if ($vh == $house2) {
      $house2Valid = true;
    }
  }
  if (!$house1Valid || !$house2Valid) {
    $errors[] = "유효한 호그와트 기숙사를 선택해 주세요.";
  }

  if (sizeof($errors) == 0) {
    if (isBlankText($major)) {
      $major = "미입력";
    }
    if (isBlankText($interviewDate)) {
      $interviewDate = "추후 협의";
    }
    if (isBlankText($message)) {
      $message = "작성 내용 없음";
    }

    $createdApplication = [
      "name" => $name,
      "email" => $email,
      "tel" => $tel,
      "major" => $major,
      "interview_date" => $interviewDate,
      "interview_time" => $interviewTime,
      "message" => $message,
      "house1" => $house1,
      "house2" => $house2,
      "created_at" => date("Y-m-d H:i:s")
    ];

    $applications[] = $createdApplication;
  }
}

$totalApplicants = sizeof($applications);
?>
<!doctype html>
<html lang="ko">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>입학 지원서 접수 결과 | Mischief</title>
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
      <a href="index.html#apply" class="active">Membership Application</a>
      <a href="index.html#faq">FAQ</a>
      <a href="applications.php" class="nav-php-link">🏰 기숙사별 지원 현황</a>
    </nav>

    <main class="php-page-main">
      <section class="php-container">
        <?php if (!$hasPostData) { ?>
          <div class="magic-panel">
            <h2>🦉 Mischief 동아리 입학 지원 안내</h2>
            <p class="panel-subtext">
              가입 신청서는 메인 페이지의 <strong>Membership Application</strong> 양식에서 작성하여 제출하실 수 있습니다.
            </p>
            <div class="php-action-row">
              <a href="index.html#apply" class="magic-btn gold-btn link-btn">가입 지원서 작성하러 가기</a>
              <a href="applications.php" class="magic-btn link-btn">기숙사별 지원 현황 보기</a>
            </div>
          </div>

        <?php } elseif (sizeof($errors) > 0) { ?>
          <div class="magic-panel error-panel">
            <h2>⚠️ 지원서 접수 오류</h2>
            <p class="panel-subtext">아래 항목을 확인한 뒤 다시 제출해 주세요.</p>
            <ul class="php-error-list">
              <?php
              foreach ($errors as $err) {
                echo "<li>" . cleanText($err) . "</li>";
              }
              ?>
            </ul>
            <div class="php-action-row">
              <a href="index.html#apply" class="magic-btn link-btn">지원서 작성 화면으로 돌아가기</a>
            </div>
          </div>

        <?php } else {
          $selectedHouseInfo = getHouseInfo($createdApplication["house1"]);
        ?>
          <div class="magic-panel acceptance-letter-card">
            <div class="letter-seal-header">
              <img
                src="<?php echo cleanText($selectedHouseInfo["image"]); ?>"
                alt="<?php echo cleanText($createdApplication["house1"]); ?>"
                class="letter-house-crest"
              />
              <div>
                <h2>🎉 호그와트 입학 지원서가 정상 접수되었습니다!</h2>
                <p class="panel-subtext">
                  환영합니다, <strong><?php echo cleanText($createdApplication["name"]); ?></strong>님! 현재 총 <strong><?php echo $totalApplicants; ?>명</strong>의 예비 마법사 지원서가 접수되었습니다.
                </p>
              </div>
            </div>

            <div class="letter-details-grid">
              <div class="letter-detail-item">
                <strong>지원자 성명</strong>
                <span><?php echo cleanText($createdApplication["name"]); ?></span>
              </div>
              <div class="letter-detail-item">
                <strong>전공 (Major)</strong>
                <span><?php echo cleanText($createdApplication["major"]); ?></span>
              </div>
              <div class="letter-detail-item">
                <strong>이메일</strong>
                <span><?php echo cleanText(strtolower($createdApplication["email"])); ?></span>
              </div>
              <div class="letter-detail-item">
                <strong>연락처</strong>
                <span><?php echo cleanText($createdApplication["tel"]); ?></span>
              </div>
              <div class="letter-detail-item">
                <strong>희망 기숙사</strong>
                <span>
                  1지망: <?php echo cleanText($createdApplication["house1"]); ?> (<?php echo cleanText($selectedHouseInfo["ko"]); ?>)
                  / 2지망: <?php echo cleanText($createdApplication["house2"]); ?>
                </span>
              </div>
              <div class="letter-detail-item">
                <strong>희망 면접 일시</strong>
                <span>
                  <?php echo cleanText($createdApplication["interview_date"] . " " . $createdApplication["interview_time"]); ?>
                </span>
              </div>
            </div>

            <div class="letter-motivation-box">
              <strong>자기소개 및 지원동기</strong>
              <p><?php echo formatMultiline($createdApplication["message"]); ?></p>
            </div>

            <p class="sorting-note">
              🪄 <strong><?php echo cleanText($selectedHouseInfo["ko"]); ?> (<?php echo cleanText($selectedHouseInfo["traits"]); ?>)</strong> 배정 심사가 진행됩니다. 면접 희망 일시를 변경하거나 기숙사별 지원 현황을 확인하려면 아래 버튼을 눌러주세요.
            </p>

            <div class="php-action-row">
              <form action="applications.php" method="post" style="display: inline; margin: 0;">
                <input type="hidden" name="action" value="open_from_submit" />
                <input type="hidden" name="custom_name" value="<?php echo cleanText($createdApplication["name"]); ?>" />
                <input type="hidden" name="custom_email" value="<?php echo cleanText($createdApplication["email"]); ?>" />
                <input type="hidden" name="custom_tel" value="<?php echo cleanText($createdApplication["tel"]); ?>" />
                <input type="hidden" name="custom_major" value="<?php echo cleanText($createdApplication["major"]); ?>" />
                <input type="hidden" name="custom_date" value="<?php echo cleanText($createdApplication["interview_date"]); ?>" />
                <input type="hidden" name="custom_time" value="<?php echo cleanText($createdApplication["interview_time"]); ?>" />
                <input type="hidden" name="custom_message" value="<?php echo cleanText($createdApplication["message"]); ?>" />
                <input type="hidden" name="custom_house1" value="<?php echo cleanText($createdApplication["house1"]); ?>" />
                <input type="hidden" name="custom_house2" value="<?php echo cleanText($createdApplication["house2"]); ?>" />
                <input type="hidden" name="custom_created" value="<?php echo cleanText($createdApplication["created_at"]); ?>" />
                <button type="submit" class="magic-btn gold-btn">🗓️ 면접 일정 수정 및 지원 현황 보기</button>
              </form>
              <a href="index.html" class="magic-btn link-btn">🏠 메인 페이지로 이동</a>
            </div>
          </div>
        <?php } ?>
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
