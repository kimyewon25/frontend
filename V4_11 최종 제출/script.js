// 주석1- 동아리 이름, 분류, 설립 연도, 학회장, 활동 인원, 소속 대학 속성과 소개 문구 반환 메서드를 가진 객체 정의
const clubInfo = {
  clubName: "Mischief",
  category: "중앙 해리포터 덕질 동아리",
  foundingYear: 2018,
  president: "Kim Yewon (김예원)",
  memberCount: 64,
  university: "한국외국어대학교 (HUFS)",
  getFormattedDescription: function () {
    return (
      this.clubName +
      " 동아리는 " +
      this.foundingYear +
      "년에 설립된 " +
      this.university +
      " 소속 " +
      this.category +
      "입니다. 현재 학회장 " +
      this.president +
      "을 중심으로 총 " +
      this.memberCount +
      "명의 마법사 부원들이 네 기숙사에서 활발히 활동하고 있습니다."
    );
  },
};

// 주석2- 웹페이지가 로드될 때 동아리 객체의 속성값들과 메서드 실행 결과를 HTML 화면에 동적으로 출력하는 함수
function displayClubInformation() {
  document.getElementById("club-prop-name").textContent = clubInfo.clubName;
  document.getElementById("club-prop-category").textContent = clubInfo.category;
  document.getElementById("club-prop-year").textContent =
    clubInfo.foundingYear + "년";
  document.getElementById("club-prop-president").textContent =
    clubInfo.president;
  document.getElementById("club-prop-members").textContent =
    clubInfo.memberCount + "명";
  document.getElementById("club-prop-university").textContent =
    clubInfo.university;

  const summaryElement = document.querySelector("#club-method-description");
  summaryElement.textContent = clubInfo.getFormattedDescription();

  document.getElementById("header-club-name").textContent = clubInfo.clubName;
}

let isDarkTheme = false;
let descriptionFontSize = 16;

const welcomeMessages = [
  "호그와트 입학통지서를 받은 마법사 여러분, 환영합니다!",
  '"I solemnly swear that I am up to no good."',
  "기숙사 배정 모자가 여러분의 용기와 지혜를 기다리고 있습니다!",
  '"Mischief Managed!"',
];
let welcomeIndex = 0;

// 주석3- 버튼 클릭 시 웹페이지의 배경색과 다크 테마 클래스를 전환하여 야간/밝은 모드를 바꾸는 함수
function toggleWebpageTheme() {
  const bodyElement = document.getElementById("container");
  const themeBtn = document.querySelector("#theme-toggle-btn");

  isDarkTheme = !isDarkTheme;

  if (isDarkTheme) {
    bodyElement.style.backgroundColor = "#0d0712";
    bodyElement.classList.add("dark-theme");
    themeBtn.textContent = "☀️ 밝은 모드 설정";
  } else {
    bodyElement.style.backgroundColor = "rgb(255, 237, 221)";
    bodyElement.classList.remove("dark-theme");
    themeBtn.textContent = "🌙 야간 모드 설정";
  }
}

// 주석4- querySelectorAll()로 동아리 소개 문단들을 모두 선택해 글자 크기를 확대하거나 축소하는 화살표 함수
const updateDescriptionFontSize = (delta) => {
  const nextSize = descriptionFontSize + delta;

  if (nextSize < 12 || nextSize > 26) {
    return;
  }

  descriptionFontSize = nextSize;
  const paragraphs = document.querySelectorAll(
    "#about .club-desc-target p, #about .about-contents-texts p",
  );

  for (const p of paragraphs) {
    p.style.fontSize = descriptionFontSize + "px";
  }

  document.getElementById("font-size-display").textContent =
    "글자 크기: " + descriptionFontSize + "px";
};

// 주석5- Member Benefits 섹션의 display 스타일을 확인하여 화면에서 숨기거나 다시 보이게 토글하는 함수
function toggleBenefitsSection() {
  const benefitsSection = document.querySelector("#benefits");
  const toggleBtn = document.getElementById("toggle-benefits-btn");

  if (benefitsSection.style.display === "none") {
    benefitsSection.style.display = "block";
    toggleBtn.textContent = "Member Benefits 숨기기";
  } else {
    benefitsSection.style.display = "none";
    toggleBtn.textContent = "Member Benefits 보이기";
  }
}

// 주석6- 환영 메시지 배열의 인덱스를 순환시켜 버튼을 누를 때마다 새로운 환영 문구로 변경하는 함수
function changeWelcomeMessage() {
  welcomeIndex = (welcomeIndex + 1) % welcomeMessages.length;
  const welcomeEl = document.querySelector("#welcome-message");
  welcomeEl.textContent = welcomeMessages[welcomeIndex];
}

// 주석7- 동아리의 주요 활동 이름, 분류, 설명 속성을 담은 활동 객체들의 배열 정의
const clubActivities = [
  {
    name: "Sorting Ceremony",
    category: "OT",
    description: "각자의 취향과 성격에 따라 기숙사가 정해집니다.",
  },
  {
    name: "Pop-up visit",
    category: "나들이",
    description: "해리포터 팝업에 방문하여 구경하고 즐기는 시간을 가집니다.",
  },
  {
    name: "House Cup Award",
    category: "대회",
    description: "기숙사끼리 경쟁하여 최종 우승팀이 House Cup을 얻습니다.",
  },
  {
    name: "Triwizard",
    category: "대회",
    description: "타대학 동아리와 연합하여 체육 대회, 퀴즈 등을 실시합니다.",
  },
  {
    name: "Quidditch",
    category: "대회",
    description: "기숙사 대항 구기종목 대회를 실시합니다.",
  },
  {
    name: "Fall Festival",
    category: "축제",
    description: "butter beer와 함께 영화 상영회, 주점 등을 즐겨보세요.",
  },
  {
    name: "Harry Potter Run",
    category: "축제",
    description: "해리포터 분장을 하고 기부 마라톤을 뛰러가요.",
  },
];

// 주석8- 전달받은 활동 배열을 for...of 반복문으로 순회하여 활동 테이블 본문(tbody)을 동적으로 생성하는 함수
function renderActivities(activityList) {
  const tbody = document.getElementById("activity-tbody");
  const emptyMsg = document.getElementById("activity-empty-msg");

  if (activityList.length === 0) {
    tbody.innerHTML = "";
    emptyMsg.style.display = "block";
    emptyMsg.textContent =
      "🦉 검색하신 이름과 일치하는 마법 동아리 활동이 없습니다. 다른 검색어를 입력해 주세요.";
    return;
  }

  emptyMsg.style.display = "none";
  let rowsHtml = "";

  for (const activity of activityList) {
    rowsHtml +=
      "<tr>" +
      "<td>" +
      activity.name +
      "</td>" +
      "<td>" +
      activity.category +
      "</td>" +
      "<td>" +
      activity.description +
      "</td>" +
      "</tr>";
  }

  tbody.innerHTML = rowsHtml;
}

// 주석9- 검색창 입력값에 trim(), toLowerCase(), includes()를 적용하여 대소문자 구분 없이 활동을 실시간 필터링하는 함수
function searchActivitiesByName() {
  const searchInput = document.getElementById("activity-search");
  const keyword = searchInput.value.trim().toLowerCase();
  const filtered = [];

  for (let i = 0; i < clubActivities.length; i++) {
    const activityNameLower = clubActivities[i].name.toLowerCase();
    if (activityNameLower.includes(keyword)) {
      filtered.push(clubActivities[i]);
    }
  }

  renderActivities(filtered);
}

// 주석10- 입력된 이메일 주소에 공백이 없고 '@'와 '.'이 올바른 순서와 위치에 포함되어 있는지 검사하는 함수
const isValidEmailFormat = (email) => {
  const atIndex = email.indexOf("@");
  const lastDotIndex = email.lastIndexOf(".");
  const hasSpace = email.includes(" ");

  return (
    !hasSpace &&
    atIndex > 0 &&
    lastDotIndex > atIndex + 1 &&
    lastDotIndex < email.length - 1
  );
};

// 주석11- 가입 신청서의 모든 입력값을 읽어 if / else if / else 문으로 유효성을 검증하고 미리보기와 확인 메시지를 표시하는 함수
function processMembershipForm(mode) {
  const nameVal = document.getElementById("fname").value.trim();
  const emailVal = document.getElementById("fmail").value.trim();
  const telVal = document.getElementById("ftel").value.trim();
  const majorVal = document.getElementById("fmajor").value.trim();
  const dateVal = document.getElementById("fdate").value;
  const timeVal = document.getElementById("ftime").value;
  const commentsVal = document.getElementById("fmessage").value.trim();
  const house1Val = document.getElementById("fhouse1").value;
  const house2Val = document.getElementById("fhouse2").value;

  const feedbackBox = document.getElementById("form-feedback-box");
  const previewSection = document.getElementById("application-preview-section");
  const previewContent = document.getElementById("application-preview-content");

  feedbackBox.style.display = "block";

  let isValid = false;

  if (nameVal === "") {
    feedbackBox.className = "form-feedback error";
    feedbackBox.textContent = "⚠️ 오류: 지원자 이름을 입력해 주세요.";
    previewSection.style.display = "none";
  } else if (emailVal === "") {
    feedbackBox.className = "form-feedback error";
    feedbackBox.textContent = "⚠️ 오류: 이메일 주소를 입력해 주세요.";
    previewSection.style.display = "none";
  } else if (!isValidEmailFormat(emailVal)) {
    feedbackBox.className = "form-feedback error";
    feedbackBox.textContent =
      "⚠️ 오류: 올바른 이메일 형식(예: wizard@marauders.gmail)으로 입력해 주세요.";
    previewSection.style.display = "none";
  } else if (telVal === "") {
    feedbackBox.className = "form-feedback error";
    feedbackBox.textContent = "⚠️ 오류: 연락처를 입력해 주세요.";
    previewSection.style.display = "none";
  } else {
    isValid = true;
    feedbackBox.className = "form-feedback success";
    if (mode === "submit") {
      feedbackBox.textContent =
        "🎉 가입 신청 완료! 환영합니다, " +
        nameVal +
        "님! 선택하신 1지망 기숙사 [" +
        house1Val +
        "] 배정 심사를 위한 입학 지원서가 성공적으로 접수되었습니다.";
    } else {
      feedbackBox.textContent =
        "✅ 지원서 필수란 작성 통과! " +
        nameVal +
        "님의 희망 기숙사 [" +
        house1Val +
        "] 지원서 미리보기가 아래에 생성되었습니다. 지원자가 한 기숙사에 몰릴 경우 면접 결과에 따라 2지망 기숙사로 배정될 수 있습니다.";
    }

    previewSection.style.display = "block";
    previewContent.innerHTML =
      "<p><strong>이름 (Name):</strong> " +
      escapeHtml(nameVal) +
      "</p>" +
      "<p><strong>이메일 (Email):</strong> " +
      escapeHtml(emailVal) +
      "</p>" +
      "<p><strong>연락처 (Tel):</strong> " +
      escapeHtml(telVal) +
      "</p>" +
      "<p><strong>전공 (Major):</strong> " +
      (majorVal !== "" ? escapeHtml(majorVal) : "미입력") +
      "</p>" +
      "<p><strong>희망 기숙사 (Dropdown):</strong> 1지망 " +
      escapeHtml(house1Val) +
      " / 2지망 " +
      escapeHtml(house2Val) +
      "</p>" +
      "<p><strong>면접 희망 일시:</strong> " +
      (dateVal !== "" ? dateVal : "미정") +
      " " +
      (timeVal !== "" ? timeVal : "") +
      "</p>" +
      "<p><strong>자기소개 및 지원동기:</strong> " +
      (commentsVal !== "" ? escapeHtml(commentsVal) : "작성 내용 없음") +
      "</p>";
  }

  return isValid;
}

// 주석12- 사용자 입력 문자열을 innerHTML에 넣기 전 특수문자를 치환하여 안전하게 출력하는 보조 함수
function escapeHtml(str) {
  return str
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;");
}

// 주석13- 중복 항목 2개가 포함된 초기 관심 분야 배열을 생성한 뒤 Set으로 변환하여 중복을 자동 제거
const initialInterestsArray = [
  "해리포터 원서 읽기",
  "마법 주문 연구",
  "퀴디치 경기",
  "호그와트 굿즈 수집",
  "버터맥주 & 마법약 제조",
  "기숙사 상식 퀴즈",
  "마법 주문 연구",
  "퀴디치 경기",
];

const clubInterestsSet = new Set(initialInterestsArray);

// 주석14- Set에 저장된 고유 관심 분야 목록과 size 속성을 이용한 총개수를 웹페이지에 표시하는 함수
function renderClubInterests() {
  const listElement = document.getElementById("interests-list");
  const countElement = document.getElementById("interests-count");

  let itemsHtml = "";
  for (const interest of clubInterestsSet) {
    itemsHtml += "<li>✨ " + escapeHtml(interest) + "</li>";
  }

  listElement.innerHTML = itemsHtml;
  countElement.textContent = clubInterestsSet.size;
}

// 주석15- 새로운 관심 분야 입력 시 has()로 중복 여부를 먼저 확인하고 고유한 항목만 Set에 add()하는 함수
function addClubInterest() {
  const inputElement = document.getElementById("interest-input");
  const feedbackElement = document.getElementById("interest-feedback");
  const newInterest = inputElement.value.trim();

  if (newInterest === "") {
    feedbackElement.textContent = "⚠️ 추가할 관심 분야 이름을 입력해 주세요.";
    return;
  }

  if (clubInterestsSet.has(newInterest)) {
    feedbackElement.textContent =
      "ℹ️ '" +
      newInterest +
      "' 항목은 이미 목록에 존재하므로 총개수가 증가하지 않습니다.";
  } else {
    clubInterestsSet.add(newInterest);
    renderClubInterests();
    feedbackElement.textContent =
      "✅ 새로운 관심 분야 '" + newInterest + "'이(가) 추가되었습니다!";
  }

  inputElement.value = "";
}

// 주석16- 동아리 정기 행사 이름과 현재 참가자 수를 키-값 쌍으로 관리하는 Map 객체 생성
const eventParticipationMap = new Map([
  ["Sorting Ceremony", 42],
  ["Triwizard", 28],
  ["Quidditch", 36],
  ["Fall Festival", 55],
]);

// 주석17- Map의 행사별 신청 인원 표를 갱신하고 values() 반복문으로 전체 참가자 합계를 계산해 표시하는 함수
function renderEventParticipation() {
  const mapTbody = document.getElementById("event-map-tbody");
  const totalElement = document.getElementById("total-participants");

  let tableHtml = "";
  eventParticipationMap.forEach(function (count, eventName) {
    tableHtml +=
      "<tr>" +
      "<td>" +
      eventName +
      "</td>" +
      "<td>" +
      count +
      "명</td>" +
      "</tr>";
  });
  mapTbody.innerHTML = tableHtml;

  let totalParticipants = 0;
  for (const count of eventParticipationMap.values()) {
    totalParticipants += count;
  }
  totalElement.textContent = totalParticipants;
}

// 주석18- 드롭다운에서 선택된 행사의 인원을 get()으로 조회한 뒤 set()으로 1명 증가시키고 통계를 즉시 갱신하는 함수
function registerOneParticipant() {
  const selectElement = document.getElementById("event-select");
  const feedbackElement = document.getElementById("event-register-feedback");
  const selectedEvent = selectElement.value;

  const currentCount = eventParticipationMap.get(selectedEvent);
  eventParticipationMap.set(selectedEvent, currentCount + 1);

  renderEventParticipation();
  feedbackElement.textContent =
    "🎉 [" +
    selectedEvent +
    "] 에 추가 신청되었습니다! (현재 " +
    eventParticipationMap.get(selectedEvent) +
    "명)";
}

const futureClubEventDate = new Date(2026, 11, 31, 20, 0, 0);

// 주석19- Date 객체와 Math.floor()를 활용해 연말 무도회까지 남은 일·시간·분·초를 계산하고 종료 여부를 분기 처리하는 함수
function updateEventCountdown() {
  const now = new Date();
  document.getElementById("current-datetime").textContent =
    now.toLocaleDateString("en-US") + " " + now.toLocaleTimeString("en-US");

  const diffMs = futureClubEventDate - now;
  const countdownElement = document.getElementById("countdown-display");

  if (diffMs > 0) {
    const days = Math.floor(diffMs / (1000 * 60 * 60 * 24));
    const hours = Math.floor(
      (diffMs % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60),
    );
    const minutes = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((diffMs % (1000 * 60)) / 1000);

    countdownElement.textContent =
      "Time remaining until the ball starts: " +
      days +
      " days " +
      hours +
      " hours " +
      minutes +
      " minutes " +
      seconds +
      " seconds";
  } else {
    countdownElement.textContent =
      "🎄 The Hogwarts Year-End Christmas Ball has already started or ended!";
  }
}

let announcementTimeoutId = null;

// 주석20- 헤더 우측의 실시간 시계에 현재 시각을 표시하는 함수
function updateHeaderClock() {
  const now = new Date();
  document.getElementById("live-clock").textContent =
    now.toLocaleTimeString("ko-KR");
}

// 주석21- 동아리 공지 배너를 화면에 표시하고 setTimeout()으로 5초 후 자동으로 숨기는 함수
function showClubAnnouncement() {
  const banner = document.getElementById("club-announcement");
  banner.textContent =
    "📢 [Mischief 동아리 긴급 공지] 이번 주 금요일 오후 6시, 학생회관 동아리방에서 신입 부원 기숙사 배정식과 버터맥주 환영회가 진행됩니다! (5초 후 자동으로 닫힙니다)";
  banner.style.display = "block";

  if (announcementTimeoutId !== null) {
    clearTimeout(announcementTimeoutId);
  }

  announcementTimeoutId = setTimeout(function () {
    banner.style.display = "none";
  }, 5000);
}

const bgmAudio = document.getElementById("club-bgm");
const bgmStatus = document.getElementById("bgm-status");
const bgmPlayBtn = document.getElementById("bgm-play-btn");
const bgmPauseBtn = document.getElementById("bgm-pause-btn");
const topQuote = document.getElementById("top-mischief-quote");
const topQuoteContainer = document.querySelector("#about .mischief-quote");

// 주석22- BGM ON 버튼 클릭 시 배경음악을 재생하고 상단 인용구와 버튼 후광 효과를 활성화하는 함수
function playClubBgm() {
  bgmAudio.play();
  bgmStatus.textContent = "BGM 재생 중 ♪";
  topQuote.textContent = '"I solemnly swear that I am up to no good."';
  topQuoteContainer.classList.add("bgm-playing");
  bgmPlayBtn.classList.add("lumos-active");
  bgmPauseBtn.classList.remove("lumos-active");
}

// 주석23- BGM OFF 버튼 클릭 시 배경음악을 일시정지하고 상단 인용구를 "Mischief Managed!"로 변경하는 함수
function pauseClubBgm() {
  bgmAudio.pause();
  bgmStatus.textContent = "BGM 일시정지";
  topQuote.textContent = '"Mischief Managed!"';
  topQuoteContainer.classList.remove("bgm-playing");
  bgmPauseBtn.classList.add("lumos-active");
  bgmPlayBtn.classList.remove("lumos-active");
}

// 주석24- 조직도에서 선택한 부서 탭에 해당하는 부서만 화면에 표시하고 인원 수를 집계하여 안내하는 함수
function filterOrganizationByDept(selectedDept) {
  const deptSections = document.querySelectorAll(
    "#organization .org-dept-section",
  );
  const filterButtons = document.querySelectorAll(".org-filter-btn");
  const statusElement = document.getElementById("org-filter-status");

  let visibleMembers = 0;

  for (const section of deptSections) {
    const deptName = section.getAttribute("data-dept");
    const memberCards = section.querySelectorAll("div");

    if (selectedDept === "all" || deptName === selectedDept) {
      section.style.display = "block";
      visibleMembers += memberCards.length;
    } else {
      section.style.display = "none";
    }
  }

  for (const btn of filterButtons) {
    if (btn.getAttribute("data-dept") === selectedDept) {
      btn.classList.add("active-tab");
    } else {
      btn.classList.remove("active-tab");
    }
  }

  if (selectedDept === "all") {
    statusElement.textContent =
      "현재 표시 중: 전체 부서 (총 " + visibleMembers + "명)";
  } else {
    statusElement.textContent =
      "현재 표시 중: " + selectedDept + " (" + visibleMembers + "명)";
  }
}

// 주석25- 개별 FAQ 질문을 클릭했을 때 해당 답변 영역을 펼치거나 접고 화살표 방향을 바꾸는 함수
function toggleFaqItem(faqItem) {
  const answerBox = faqItem.querySelector(".faq-answer");
  const arrowSpan = faqItem.querySelector(".faq-arrow");

  if (answerBox.style.display === "none") {
    answerBox.style.display = "block";
    arrowSpan.textContent = "▲";
  } else {
    answerBox.style.display = "none";
    arrowSpan.textContent = "▼";
  }
}

// 주석26- 전체 펼치기 또는 전체 접기 버튼 클릭 시 모든 FAQ 답변 항목을 한 번에 열거나 닫는 함수
function setAllFaqItems(shouldOpen) {
  const allFaqItems = document.querySelectorAll("#faq .faq-item");

  for (const item of allFaqItems) {
    const answerBox = item.querySelector(".faq-answer");
    const arrowSpan = item.querySelector(".faq-arrow");

    if (shouldOpen) {
      answerBox.style.display = "block";
      arrowSpan.textContent = "▲";
    } else {
      answerBox.style.display = "none";
      arrowSpan.textContent = "▼";
    }
  }
}

// 주석27- 페이지 로드 시 초기 화면 데이터를 렌더링하고 setInterval()로 카운트다운과 실시간 시계를 1초마다 갱신
displayClubInformation();
renderActivities(clubActivities);
renderClubInterests();
renderEventParticipation();

updateEventCountdown();
setInterval(updateEventCountdown, 1000);

updateHeaderClock();
setInterval(updateHeaderClock, 1000);

// 주석28- 각 버튼, 입력창, 신청서 폼, 조직도 탭, FAQ 항목 등 사용자 상호작용 요소에 addEventListener() 등록
document
  .getElementById("theme-toggle-btn")
  .addEventListener("click", toggleWebpageTheme);

document
  .getElementById("font-increase-btn")
  .addEventListener("click", function () {
    updateDescriptionFontSize(2);
  });

document
  .getElementById("font-decrease-btn")
  .addEventListener("click", function () {
    updateDescriptionFontSize(-2);
  });

document
  .getElementById("toggle-benefits-btn")
  .addEventListener("click", toggleBenefitsSection);

document
  .getElementById("welcome-btn")
  .addEventListener("click", changeWelcomeMessage);

document
  .getElementById("activity-search")
  .addEventListener("input", searchActivitiesByName);

const commentTextarea = document.getElementById("fmessage");
const charCountSpan = document.getElementById("comment-char-count");

commentTextarea.addEventListener("input", function () {
  charCountSpan.textContent = "(" + commentTextarea.value.length + "자)";
});

document.getElementById("preview-btn").addEventListener("click", function () {
  processMembershipForm("preview");
});

const applicationForm = document.getElementById("application-form");
applicationForm.addEventListener("submit", function (event) {
  const isValid = processMembershipForm("submit");
  if (!isValid || window.location.protocol === "file:") {
    event.preventDefault();
  }
});

applicationForm.addEventListener("reset", function () {
  charCountSpan.textContent = "(0자)";
  document.getElementById("form-feedback-box").style.display = "none";
  document.getElementById("application-preview-section").style.display = "none";
});

document
  .getElementById("add-interest-btn")
  .addEventListener("click", addClubInterest);

document
  .getElementById("interest-input")
  .addEventListener("keydown", function (event) {
    if (event.key === "Enter") {
      event.preventDefault();
      addClubInterest();
    }
  });

document
  .getElementById("register-event-btn")
  .addEventListener("click", registerOneParticipant);

document
  .getElementById("announcement-btn")
  .addEventListener("click", showClubAnnouncement);

bgmPlayBtn.addEventListener("click", playClubBgm);
bgmPauseBtn.addEventListener("click", pauseClubBgm);

bgmAudio.addEventListener("play", function () {
  bgmStatus.textContent = "BGM 재생 중 ♪";
  topQuoteContainer.classList.add("bgm-playing");
});

bgmAudio.addEventListener("pause", function () {
  bgmStatus.textContent = "BGM 일시정지";
  topQuoteContainer.classList.remove("bgm-playing");
});

const orgFilterButtons = document.querySelectorAll(".org-filter-btn");
for (const button of orgFilterButtons) {
  button.addEventListener("click", function () {
    const targetDept = button.getAttribute("data-dept");
    filterOrganizationByDept(targetDept);
  });
}

const faqItems = document.querySelectorAll("#faq .faq-item");
for (const item of faqItems) {
  const questionBtn = item.querySelector(".faq-question-btn");
  questionBtn.addEventListener("click", function () {
    toggleFaqItem(item);
  });
}

document
  .getElementById("faq-open-all-btn")
  .addEventListener("click", function () {
    setAllFaqItems(true);
  });

document
  .getElementById("faq-close-all-btn")
  .addEventListener("click", function () {
    setAllFaqItems(false);
  });
