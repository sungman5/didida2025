// 썸네일 없을 시 썸네일 위치에 그라데이션 및 제목 표시
(() => {
    const nullThumbnails = document.querySelectorAll('.thumbnail-null')
    const backgroundColors = [
        "linear-gradient(135deg, #fceabb, #f8b500)",
        "linear-gradient(135deg, #fdfcfb, #e2d1c3)",
        "linear-gradient(135deg, #c6ffdd, #fbd786, #f7797d)",
        "linear-gradient(135deg, #ffecd2, #fcb69f)",
        "linear-gradient(135deg, #f6d365, #fda085)",
        "linear-gradient(135deg, #fbc2eb, #a6c1ee)",
        "linear-gradient(135deg, #d4fc79, #96e6a1)",
        "linear-gradient(135deg, #fddb92, #d1fdff)",
        "linear-gradient(135deg, #e0c3fc, #8ec5fc)",
        "linear-gradient(135deg, #fff1eb, #ace0f9)"
    ]

    function setThumbnailNullBackground() {
        for (let i = 0; i < nullThumbnails.length; i++) {
            const randomIndex = Math.floor(Math.random() * backgroundColors.length);
            nullThumbnails[i].style.backgroundImage = backgroundColors[randomIndex];
        }
    }

    window.addEventListener('DOMContentLoaded', setThumbnailNullBackground)
})();

// 맨위로

// 맨 위로 이동 버튼 (#go-to-top)
(() => {
    const btnTop = document.getElementById('go-to-top');
    if (!btnTop) return;

    // 클릭 시 부드럽게 맨 위로 이동
    btnTop.addEventListener('click', (e) => {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // 스크롤 위치에 따라 버튼 표시/숨김
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            btnTop.style.opacity = '1';
            btnTop.style.pointerEvents = 'auto';
        } else {
            btnTop.style.opacity = '0';
            btnTop.style.pointerEvents = 'none';
        }
    });

    // 초기 상태
    btnTop.style.transition = 'opacity 0.3s ease';
    btnTop.style.opacity = '0';
    btnTop.style.pointerEvents = 'none';
})();

(() => {
    const header = document.querySelector('.site-header');
    const main = document.querySelector('main');
    const facilityAside = document.querySelector('aside');

    window.addEventListener('DOMContentLoaded', () => {
        main.style.paddingTop = `${header.offsetHeight}px`
        facilityAside.style.top = `${header.offsetHeight}px`
    })
    window.addEventListener('resize', () => {
        main.style.paddingTop = `${header.offsetHeight}px`
    })
})();


// 페이지 위치에 따른 gnb 라인 정리
(() => {
    const pathname = window.location.pathname;
    const header = document.querySelector('.header-section')
    const regionSubMenu = document.querySelectorAll('.sub_menu_header')
    const inner = document.querySelector('.inner')
    if (pathname === '/facility/' || pathname === '/programs/') {
        header.style.borderBottom = '1px solid #d1d1d1';
        inner.style.padding = '3.2rem';
        regionSubMenu.forEach(element => {
            element.style.borderBottom = '1px solid #d1d1d1';
        })
    }
})();


// 간단한: .curriculum_select_btn 클릭 시 clicked 처리(checked 클래스 토글) 및 패널 활성화
(() => {
    const group = document.getElementById('curriculum_select_btn_group');
    if (!group) return;

    const btns = group.querySelectorAll('.curriculum_select_btn');
    // 패널: 버튼 그룹을 제외한 모든 .sub_sub_menu_course
    const panels = Array.from(document.querySelectorAll('.sub_sub_menu_course'))
        .filter(el => el !== group);

    // 버튼 data-coursename → 패널 매핑
    function getPanelByCourse(name) {
        if (name === 'curriculum' || name === 'subject_course') {
            return document.getElementById('subject_course_list');
        }
        if (name === 'extracurriculum' || name === 'extracurriculum_course') {
            return document.getElementById('extracurriculum_course_list');
        }
        // all_course: id가 없는(‘전체’만 있는) 패널로 가정
        return panels.find(p => !p.id) || panels[0];
    }

    function activatePanel(name) {
        // 패널 활성화
        panels.forEach(p => p.classList.remove('active'));
        const target = getPanelByCourse(name);
        if (target) target.classList.add('active');

        // === 요구사항 ===
        // 상단 그룹에서 '전체'가 선택(checked)되면, #all_course 안의 .curriculum_select_btn 도 checked 동기화
        const panelAllBtn = document.querySelector('#all_course .curriculum_select_btn');
        // 패널 내부의 checked 초기화
        document.querySelectorAll('.sub_sub_menu_course .curriculum_select_btn.checked')
            .forEach(el => el.classList.remove('checked'));

        if (name === 'all_course' && panelAllBtn) {
            panelAllBtn.classList.add('checked');
        }

        // 상단 그룹의 '전체' 버튼도 checked 색상으로 동기화
        const topAllBtn = document.querySelector('#curriculum_select_btn_group .curriculum_select_btn[data-coursename="all_course"]');
        if (name === 'all_course' && topAllBtn) {
            topAllBtn.classList.add('checked');
        } else if (topAllBtn) {
            topAllBtn.classList.remove('checked');
        }
    }

    // 클릭 핸들러
    btns.forEach(btn => {
        btn.addEventListener('click', () => {
            btns.forEach(b => b.classList.remove('checked'));
            btn.classList.add('checked');
            activatePanel(btn.getAttribute('data-coursename') || '');
        });
    });

    // 초기 상태: 체크된 버튼 기준으로 패널 활성화
    const initial = group.querySelector('.curriculum_select_btn.checked')
        ?.getAttribute('data-coursename') || 'all_course';
    activatePanel(initial);
})();

// 프로그램 필터링
(() => {


    if (window.location.pathname !== '/programs/') return;

    const regionBtns = document.querySelectorAll('.region_sub_menu_btn');
    const subjectItems = document.querySelectorAll('.sub_sub_menu_course ul li[data-subject]');
    const cards = document.querySelectorAll('.card__item');

    // '모두' 요소 참조 (필요 시 data-* 값 맞추세요)
    const allRegionBtn = document.querySelector('.region_sub_menu_btn[data-region="all_region"]');
    // const allSubjectItem = document.querySelector('.sub_sub_menu_course ul li[data-subject="all_subject"]');

    const state = {
        region: null,   // 지역 슬러그 또는 null
        subject: null,  // 과목 슬러그 또는 null
    };

    // 코스 변경 시 과목을 지정하는 이벤트 수신: 지역은 유지, 과목만 갱신
    window.addEventListener('programs:set-subject', (e) => {
        const detail = e && e.detail ? e.detail : {};
        const nextSubject = (detail.subject || '').trim();

        // 지역은 외부에서 그대로 유지 (state.region 변경 없음)
        state.subject = nextSubject === '' ? null : nextSubject;

        // UI 동기화: 활성 코스 메뉴 안에서 해당 과목을 체크
        document.querySelectorAll('.sub_sub_menu_course ul li').forEach(li => li.classList.remove('checked'));
        if (state.subject) {
            const target = document.querySelector(`.sub_sub_menu_course.active ul li[data-subject="${state.subject}"]`);
            if (target) target.classList.add('checked');
        } else {
            const activeAll = document.querySelector('.sub_sub_menu_course.active ul li[data-subject="all_subject"]')
                || document.querySelector('.sub_sub_menu_course.active ul li:not([data-subject])');
            if (activeAll) activeAll.classList.add('checked');
        }

        // 필터 적용
        syncAllCheckedUI();
        applyFilter();
    });

    function getActiveAllSubjectItem() {
        return document.querySelector('.sub_sub_menu_course.active ul li[data-subject="all_subject"]')
            || document.querySelector('.sub_sub_menu_course.active ul li:not([data-subject])');
    }

    function syncAllCheckedUI() {
        // region
        regionBtns.forEach(b => b.classList.remove('checked'));
        if (state.region === null && allRegionBtn) {
            allRegionBtn.classList.add('checked');
        } else if (state.region) {
            const target = Array.from(regionBtns).find(b => (b.dataset.region || '').trim().toLowerCase() === state.region);
            if (target) target.classList.add('checked');
        }
        // subject (only affect the ACTIVE sub menu visually)
        const subjectItemsAll = document.querySelectorAll('.sub_sub_menu_course ul li');
        subjectItemsAll.forEach(it => it.classList.remove('checked'));

        const activeAll = getActiveAllSubjectItem();
        if (state.subject === null) {
            if (activeAll) activeAll.classList.add('checked');
        } else {
            const target = document.querySelector(
                `.sub_sub_menu_course.active ul li[data-subject="${state.subject}"]`
            );
            if (target) target.classList.add('checked');
        }
    }

    // 현재 선택된 region만 반영하여, 과목별 프로그램 수 계산
    function computeSubjectCountsForRegion(region) {
        const counts = Object.create(null);
        cards.forEach(card => {
            const regionTokens = (card.dataset.region || '')
                .split(' ')
                .map(s => s.trim().toLowerCase())
                .filter(Boolean);
            const regionOK = !region || regionTokens.includes(region);
            if (!regionOK) return;
            const subj = (card.dataset.subject || '').trim().toLowerCase();
            if (!subj) return;
            counts[subj] = (counts[subj] || 0) + 1;
        });
        return counts;
    }

// 과목 리스트 각 항목 옆에 미리보기 숫자 표시/갱신
    function updateSubjectCounters() {
        const counts = computeSubjectCountsForRegion(state.region || '');
        const items = document.querySelectorAll('.sub_sub_menu_course ul li[data-subject]');
        items.forEach(li => {
            const subjKey = (li.getAttribute('data-subject') || '').trim().toLowerCase();
            const n = counts[subjKey] || 0;
            let badge = li.querySelector('.subject_num_item');
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'subject_num_item';
                badge.setAttribute('aria-label', '해당 과목의 프로그램 수');
                (li.querySelector('p') || li).appendChild(badge);
            }
            badge.innerText = ` ${String(n)}`;
            // n이 0이면 과목 항목 숨김, 그렇지 않으면 표시
            if (n === 0) {
                li.style.display = 'none';
                li.setAttribute('aria-hidden', 'true');
            } else {
                li.style.display = '';
                li.removeAttribute('aria-hidden');
            }

        });
    }


    // 과목과 무관하게, 지역별 프로그램 수 총합 계산
    function computeRegionCountsAll() {
        const counts = Object.create(null);
        cards.forEach(card => {
            const regionTokens = (card.dataset.region || '')
                .split(' ')
                .map(s => s.trim().toLowerCase())
                .filter(Boolean);
            regionTokens.forEach(r => {
                counts[r] = (counts[r] || 0) + 1;
            });
        });
        return counts;
    }

    // 지역 리스트(.region_sub_menu_btn) 각 항목 옆에 미리보기 숫자 표시/갱신 (과목 무관)
    function updateRegionCounters() {
        const counts = computeRegionCountsAll();

        // 전체 프로그램 개수(과목과 무관)
        const totalAll = cards.length;

        document.querySelectorAll('.region_sub_menu_btn').forEach(li => {
            const keyRaw = (li.dataset.region || '').trim().toLowerCase();
            const isAll = keyRaw === 'all_region' || keyRaw === 'all' || keyRaw === '';
            const n = isAll ? totalAll : (counts[keyRaw] || 0);

            let badge = li.querySelector('.region_num_item');
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'region_num_item';
                badge.setAttribute('aria-label', '해당 지역의 프로그램 수');
                (li.querySelector('p') || li).appendChild(badge);
            }
            badge.innerText = ` ${String(n)}`;
        });
        updateTopCourseCounters();

    }

    // 선택된 region을 기준으로 교과/비교과별 프로그램 수 계산 (키 정규화 + 미분류 탐지)
    function computeCourseTypeCountsForRegion(region) {
        // 패널에 정의된 과목 목록으로 분류집합 구성 (소문자 키로 정규화)
        const curriculumSubjects = new Set(
            Array.from(document.querySelectorAll('#subject_course_list li[data-subject]'))
                .map(li => (li.getAttribute('data-subject') || '').trim().toLowerCase())
                .filter(Boolean)
        );
        const extracurriculumSubjects = new Set(
            Array.from(document.querySelectorAll('#extracurriculum_course_list li[data-subject]'))
                .map(li => (li.getAttribute('data-subject') || '').trim().toLowerCase())
                .filter(Boolean)
        );

        const counts = {curriculum: 0, extracurriculum: 0, unknown: 0};
        const unknownSubjects = new Set();

        cards.forEach(card => {
            // region 필터 적용 (region이 falsy면 전체로 간주)
            const regionTokens = (card.dataset.region || '')
                .split(' ')
                .map(s => s.trim().toLowerCase())
                .filter(Boolean);
            if (region && !regionTokens.includes(region)) return;

            const subjKey = (card.dataset.subject || '').trim().toLowerCase();
            if (!subjKey) {
                counts.unknown++;
                unknownSubjects.add('(empty)');
                return;
            }

            if (curriculumSubjects.has(subjKey)) counts.curriculum++;
            else if (extracurriculumSubjects.has(subjKey)) counts.extracurriculum++;
            else {
                counts.unknown++;
                unknownSubjects.add(subjKey);
            }
        });
        // 디버깅: 미분류(subject set에 없는) 항목이 있으면 콘솔 경고로 한 번에 노출
        if (counts.unknown > 0) {
            try {
                console.warn('[computeCourseTypeCountsForRegion] Unknown subjects detected:', {
                    region: region || '(all)',
                    unknownCount: counts.unknown,
                    subjects: Array.from(unknownSubjects)
                });
            } catch (_) {
            }
        }

        return counts;
    }

// 상단 그룹 버튼에 배지(숫자) 갱신
    function updateTopCourseCounters() {
        const regionKey = state.region || ''; // '' => 전체
        const {curriculum: curN, extracurriculum: extraN} = computeCourseTypeCountsForRegion(regionKey);

        const topCurrBtn = document.querySelector('#curriculum_select_btn_group .curriculum_select_btn[data-coursename="curriculum"]');
        const topExtraBtn = document.querySelector('#curriculum_select_btn_group .curriculum_select_btn[data-coursename="extracurriculum"]');

        const setBadge = (btn, n) => {
            if (!btn) return;
            let badge = btn.querySelector('.top_course_count');
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'top_course_count';
                // 스타일은 필요시 CSS로 옮겨주세요. 기본 간격만 인라인으로 지정.
                badge.style.marginLeft = '6px';
                // badge.style.fontSize = '1.5rem';
                btn.appendChild(badge);
            }
            badge.innerText = ` ${String(n)}`;
        };

        setBadge(topCurrBtn, curN);
        setBadge(topExtraBtn, extraN);
    }


    // /programs/ 전용: 필터 적용 + 결과 수 업데이트
    function applyFilter() {
        // 카드 표시/숨김
        cards.forEach(card => {
            const regionTokens = (card.dataset.region || '')
                .split(' ')
                .map(s => s.trim().toLowerCase())
                .filter(Boolean);

            const cardSubject = (card.dataset.subject || '').trim();

            const regionOK = !state.region || regionTokens.includes(state.region);
            const subjectOK = !state.subject || cardSubject === state.subject;

            card.style.display = (regionOK && subjectOK) ? 'block' : 'none';
        });

        // 현재 보이는 카드 개수
        const visibleCount = Array.from(cards).filter(card => card.style.display === 'block').length;

        // 결과 수를 .subject_num 요소(들)에 반영
        document.querySelectorAll('.subject_num').forEach(el => {
            el.innerText = String(visibleCount);
        });

        // list-title 업데이트
        const listTitle = document.getElementById('program-result');
        if (!listTitle) return;

        // Helper to get label text without trailing badge numbers
        function getMainLabelText(pEl) {
            if (!pEl) return '';
            const raw = pEl.textContent || '';
            // Remove trailing number badges like " 76" and extra spaces
            return raw.replace(/\s*\d+\s*$/, '').trim();
        }

        const regionPEl = state.region
            ? document.querySelector(`.region_sub_menu_btn[data-region="${state.region}"] p`)
            : null;
        const regionLabel = state.region
            ? (getMainLabelText(regionPEl) || state.region)
            : '전체';
        const subjectPEl = state.subject
            ? (document.querySelector(`.sub_sub_menu_course.active ul li[data-subject="${state.subject}"] p`)
                || document.querySelector(`.sub_sub_menu_course ul li[data-subject="${state.subject}"] p`))
            : null;
        const subjectLabel = state.subject
            ? (getMainLabelText(subjectPEl) || state.subject)
            : '전체';

        if (visibleCount === 0) {
            listTitle.innerHTML =
                `이런, <span class="tossface">😭</span><span style="color:#0a7aff">${regionLabel}</span> 지역에 ` +
                `<span style="color:#0a7aff">${subjectLabel} 과목</span>이 아직 없습니다.`;
        } else {
            listTitle.innerHTML =
                `<span style="color:#0a7aff">${regionLabel}</span> 지역에서 ` +
                `<span style="color:#0a7aff">${subjectLabel} 과목</span>으로 필터링한 결과`;
        }

        updateRegionCounters();
        updateSubjectCounters();
    }

    // ----- Subject 클릭 -----
    subjectItems.forEach(item => {
        item.addEventListener('click', () => {
            const slug = (item.dataset.subject || '').trim();
            const isToggleOff = state.subject === slug; // 같은 과목을 다시 클릭하여 해제

            // '모두' 처리 항목인지 판별
            // const isAll = slug === 'all_subject';
            // const isToggleOff = !isAll && state.subject === slug; // 같은 과목을 다시 클릭하여 해제하는 경우

            // 상태 갱신
            state.subject = isToggleOff ? null : slug;

            // 동일 과목 재클릭 시: 상단 그룹의 '전체' 버튼 클릭과 동일한 효과
            syncAllCheckedUI();
            applyFilter();


            // === 요구사항: 활성화된 커리큘럼에서 선택된 과목을 다시 누르면, 상단 그룹의 '전체' 버튼을 누른 것과 동일한 효과 ===
            if (isToggleOff) {
                const group = document.getElementById('curriculum_select_btn_group');
                const allBtn = group ? group.querySelector('.curriculum_select_btn[data-coursename="all_course"]') : null;
                if (allBtn) allBtn.click();
            }
        });
    });

    // ----- Region 클릭 -----
    regionBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const raw = (btn.dataset.region || '').trim().toLowerCase();
            const isAll = raw === 'all' || raw === 'all_region' || raw === '';
            const slug = isAll ? null : raw;
            const next = (state.region === slug) ? null : slug;

            // 1) 지역 상태 갱신
            state.region = next;

            // 2) 커리큘럼/과목 UI 초기화: 상단/하단 모두 "전체"
            state.subject = null;

            const topGroup = document.getElementById('curriculum_select_btn_group');
            if (topGroup) {
                topGroup.querySelectorAll('.curriculum_select_btn').forEach(b => b.classList.remove('checked'));
                const topAll = topGroup.querySelector('.curriculum_select_btn[data-coursename="all_course"]');
                if (topAll) topAll.classList.add('checked');
            }

            // 패널 활성화 및 패널 내 checked 초기화
            document.querySelectorAll('.sub_sub_menu_course').forEach(p => p.classList.remove('active'));
            const allPanel = document.getElementById('all_course');
            if (allPanel) {
                allPanel.classList.add('active');
                document.querySelectorAll('.sub_sub_menu_course .curriculum_select_btn')
                    .forEach(b => b.classList.remove('checked'));
                const panelAllBtn = allPanel.querySelector('.curriculum_select_btn');
                if (panelAllBtn) panelAllBtn.classList.add('checked');
            }

            // 3) UI 동기화 + 필터 재적용
            syncAllCheckedUI();
            applyFilter();
        });
    });

    // 초기: '모두'가 선택된 상태로 보이게 + 필터 적용
    syncAllCheckedUI();
    applyFilter();
    updateSubjectCounters();
})();


//  공간 필터링
(() => {
    if (window.location.pathname !== '/facility/') return;

    const regionBtns = document.querySelectorAll('.region_sub_menu_btn');
    const typeItems = document.querySelectorAll('#sub_menu_facility li[data-type]');
    const allTypeItem = document.querySelector('#sub_menu_facility li.type'); // "모두" 버튼 (data-type 없음)
    const cards = document.querySelectorAll('.card__item');

    // '모두' 요소 참조 (지역 필터)
    const allRegionBtn = document.querySelector('.region_sub_menu_btn[data-region="all_region"]');

    const state = {
        region: null, // 지역 슬러그 또는 null
        type: null, // 시설 유형 슬러그 또는 null
    };

    function syncAllCheckedUI() {
        // region
        regionBtns.forEach(b => b.classList.remove('checked'));
        if (state.region === null && allRegionBtn) {
            allRegionBtn.classList.add('checked');
        } else if (state.region) {
            const target = Array.from(regionBtns).find(b => (b.dataset.region || '').trim().toLowerCase() === state.region);
            if (target) target.classList.add('checked');
        }

        // type (facility)
        typeItems.forEach(it => it.classList.remove('checked'));
        if (allTypeItem) allTypeItem.classList.remove('checked');
        if (state.type === null) {
            if (allTypeItem) allTypeItem.classList.add('checked');
        } else if (state.type) {
            const target = Array.from(typeItems).find(it => (it.dataset.type || '').trim().toLowerCase() === state.type);
            if (target) target.classList.add('checked');
        }
    }

    // --- facility counting helpers (per selected region) ---
    function computeTypeCountsForRegion(region) {
        const counts = Object.create(null);
        cards.forEach(card => {
            // region: allow multiple space-separated slugs
            const regionTokens = (card.dataset.region || '')
                .split(' ')
                .map(s => s.trim().toLowerCase())
                .filter(Boolean);
            const regionOK = !region || regionTokens.includes(region);
            if (!regionOK) return;

            // facility type (prefer data-type; fallback to data-subject for compatibility)
            const typeKey = ((card.dataset.type || card.dataset.subject) || '')
                .trim()
                .toLowerCase();
            if (!typeKey) return;
            counts[typeKey] = (counts[typeKey] || 0) + 1;
        });
        return counts;
    }

    function updateTypeCounters() {
        const counts = computeTypeCountsForRegion(state.region || '');

        // 각 시설 유형 li[data-type] 옆에 배지 갱신
        const typeItemsAll = document.querySelectorAll('#sub_menu_facility li[data-type]');
        typeItemsAll.forEach(li => {
            const key = (li.getAttribute('data-type') || '').trim().toLowerCase();
            const n = counts[key] || 0;
            let badge = li.querySelector('.facility_type_count');
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'facility_type_count';
                badge.setAttribute('aria-label', '해당 시설 유형의 개수');
                (li.querySelector('p') || li).appendChild(badge);
            }
            badge.innerText = ` ${String(n)}`;

            if (n === 0) {
                li.style.display = 'none';
                li.setAttribute('aria-hidden', 'true');
            } else {
                li.style.display = '';
                li.removeAttribute('aria-hidden');
            }
        });

        // '모두' 항목(전체)에도 현재 지역 기준 총합 표시
        const allItem = document.querySelector('#sub_menu_facility li.type');
        if (allItem) {
            const totalForRegion = Array.from(cards).filter(card => {
                const regionTokens = (card.dataset.region || '')
                    .split(' ')
                    .map(s => s.trim().toLowerCase())
                    .filter(Boolean);
                return !state.region || regionTokens.includes(state.region);
            }).length;
            let badge = allItem.querySelector('.facility_type_count');
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'facility_type_count';
                badge.setAttribute('aria-label', '선택된 지역의 전체 시설 개수');
                (allItem.querySelector('p') || allItem).appendChild(badge);
            }
            badge.innerText = ` ${String(totalForRegion)}`;
        }
    }

    // --- facility region counting (ignore current type filter) ---
    function computeFacilityRegionCountsAll() {
        const counts = Object.create(null);
        cards.forEach(card => {
            const regionTokens = (card.dataset.region || '')
                .split(' ')
                .map(s => s.trim().toLowerCase())
                .filter(Boolean);
            regionTokens.forEach(r => {
                counts[r] = (counts[r] || 0) + 1;
            });
        });
        return counts;
    }

    function updateFacilityRegionCounters() {
        const counts = computeFacilityRegionCountsAll();
        const totalAll = cards.length; // 전체 시설 수

        document.querySelectorAll('.region_sub_menu_btn').forEach(li => {
            const keyRaw = (li.dataset.region || '').trim().toLowerCase();
            const isAll = keyRaw === 'all_region' || keyRaw === 'all' || keyRaw === '';
            const n = isAll ? totalAll : (counts[keyRaw] || 0);

            let badge = li.querySelector('.region_num_item');
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'region_num_item';
                badge.setAttribute('aria-label', '해당 지역의 시설 수');
                (li.querySelector('p') || li).appendChild(badge);
            }
            badge.innerText = ` ${String(n)}`;
        });
    }


    function applyFilter() {
        cards.forEach(card => {
            // region: 공백으로 합쳐진 다중 슬러그 허용
            const regionTokens = (card.dataset.region || '')
                .split(' ')
                .map(s => s.trim().toLowerCase())
                .filter(Boolean);

            // facility type (우선 data-type, 없으면 호환성 위해 data-subject)
            const cardType = ((card.dataset.type || card.dataset.subject) || '').trim().toLowerCase();

            const regionOK = !state.region || regionTokens.includes(state.region);
            const typeOK = !state.type || cardType === state.type;

            card.style.display = (regionOK && typeOK) ? 'block' : 'none';
        });

        // Helper to get label text without trailing badge numbers (local to facility section)
        function getMainLabelText(pEl) {
            if (!pEl) return '';
            const raw = pEl.textContent || '';
            return raw.replace(/\s*\d+\s*$/, '').trim();
        }


        // list-title 업데이트 (0건만 안내 문구)
        const listTitle = document.getElementById('facility-result');
        if (listTitle) {
            const visibleCount = Array.from(cards).filter(card => card.style.display === 'block').length;
            if (visibleCount === 0) {
                const regionPEl = state.region
                    ? document.querySelector(`.region_sub_menu_btn[data-region="${state.region}"] p`)
                    : null;
                const regionLabel = state.region
                    ? (getMainLabelText(regionPEl) || state.region)
                    : '전체';
                const typePEl = state.type
                    ? document.querySelector(`#sub_menu_facility li[data-type="${state.type}"] p`)
                    : null;
                const typeLabel = state.type
                    ? (getMainLabelText(typePEl) || state.type)
                    : '전체';
                listTitle.innerHTML = `<span class="tossface">😭️</span> 이런, <span style="color: #0a7aff">${regionLabel}</span>에 등록된 <span style="color: #0a7aff">${typeLabel}</span>이 없습니다`;
            } else {
                const regionPEl = state.region
                    ? document.querySelector(`.region_sub_menu_btn[data-region="${state.region}"] p`)
                    : null;
                const regionLabel = state.region
                    ? (getMainLabelText(regionPEl) || state.region)
                    : '전체';
                const typePEl = state.type
                    ? document.querySelector(`#sub_menu_facility li[data-type="${state.type}"] p`)
                    : null;
                const typeLabel = state.type
                    ? (getMainLabelText(typePEl) || state.type)
                    : '전체';
                listTitle.innerHTML = `<span style="color:#0a7aff">${regionLabel}</span> 지역에서 <span style="color:#0a7aff">${typeLabel}</span> 시설을 필터링한 결과`
            }
        }

        updateTypeCounters();
        updateFacilityRegionCounters();
    }

    // ----- Type 클릭 (facility 유형) -----
    typeItems.forEach(item => {
        item.addEventListener('click', () => {
            const slugRaw = (item.dataset.type || '').trim().toLowerCase();
            const next = (state.type === slugRaw) ? null : slugRaw; // 동일 항목 재클릭 시 해제
            state.type = next;
            syncAllCheckedUI();
            applyFilter();
        });
    });

    // '모두' 유형 클릭 시 해제
    if (allTypeItem) {
        allTypeItem.addEventListener('click', () => {
            state.type = null;
            syncAllCheckedUI();
            applyFilter();
        });
    }

    // ----- Region 클릭 -----
    regionBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const raw = (btn.dataset.region || '').trim().toLowerCase();
            const isAll = raw === 'all' || raw === 'all_region' || raw === '';

            const slug = isAll ? null : raw;
            const next = (state.region === slug) ? null : slug;

            state.region = next;
            state.type = null; // 지역 변경 시 시설 유형을 '모두'로 초기화
            syncAllCheckedUI();
            applyFilter();
        });
    });

    // 초기: '모두'가 선택된 상태로 보이게 + 필터 적용
    syncAllCheckedUI();
    applyFilter();
})();

(() => {

    function facilitySearch() {
        const input = document.getElementById('facility-program-search-input');
        const list = document.querySelector('.facility-programs-list');
        if (!input || !list) return;
        const items = Array.from(list.querySelectorAll('.facility-program-item'));

        function norm(s) {
            return (s || '')
                .toString()
                .toLowerCase()
                .normalize('NFKD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/\s+/g, ' ')
                .trim();
        }

        function applyFilter(q) {
            const nq = norm(q);
            items.forEach(li => {
                const titleEl = li.querySelector('h3');
                const title = norm(titleEl ? titleEl.textContent : '');
                li.style.display = (nq === '' || title.includes(nq)) ? '' : 'none';
            });
        }

        input.addEventListener('input', function () {
            applyFilter(this.value);
        });

        // 초기화: 페이지 진입 시 전체 보이기
        applyFilter('');
    }

    facilitySearch();
})();

// single-programs.php의 History-back 스크립트
(() => {
    const back = document.getElementById('back-to-list');
    if (!back) return;
    back.addEventListener('click', (e) => {
        e.preventDefault();
        const fallback = back.getAttribute('data-back-fallback') || back.getAttribute('href') || '/programs/';
        const ref = document.referrer || '';
        const sameOrigin = ref.startsWith(window.location.origin);
        if (sameOrigin && window.history.length > 1) {
            window.history.back();
            return;
        }
        window.location.href = fallback;
    });
})();

(() => {
    const btnTop = document.getElementById('go-to-top');
    const btnTypeInfo = document.getElementById('type-info');
    const toast = document.getElementById('didida_toast');
    // Dimmed overlay for toast (#toast_dimmed)
    let dim = document.getElementById('toast_dimmed');

    const TYPE_INFO_HTML = `
        <div class="type_info_item">
            <h4 class="type-info__title">#청소년 수련관</h4>
            <p class="type-info__desc">청소년의 건강한 성장과 발달 지원을 할 수 있는 각종 시설 및 설비가 갖춰진 종합수련시설(시·군·구 소재)</p>
        </div>
        <div class="type_info_item">
            <h4 class="type-info__title">#청소년 문화의집</h4>
            <p class="type-info__desc">청소년의 건강한 성장과 발달 지원을 할 수 있는 비교적 간단한 시설 및 설비가 갖춰진 수련시설(읍·면·동 소재)</p>
        </div>
        <div class="type_info_item">
            <h4 class="type-info__title">#청소년 수련원</h4>
            <p class="type-info__desc">청소년 체험학습 및 캠프, 워크숍 등 다양한 교육 프로그램을 운영 할 수 있는 각종 설비와 숙박 시설이 갖춰진 자연 속 종합수련시설</p>
        </div>
        <div class="type_info_item">
            <h4 class="type-info__title">#청소년 야영장</h4>
            <p class="type-info__desc">청소년들이 자연 속에서 활동할 수 있는 야외 활동 시설과 숙박 시설이 갖춰진 야영장</p>
        </div>
        <div class="type_info_item">
            <h4 class="type-info__title">#유스호스텔</h4>
            <p class="type-info__desc">청소년의 숙박에 적합한 시설·설비와 부대·편의시설을 갖추고 숙식 편의 제공, 여행 청소년의 활동을 지원하는 수련시설</p>
        </div>
    `;

    function ensureDim() {
        if (dim) return dim;
        dim = document.createElement('div');
        dim.id = 'toast_dimmed';
        // Keep positioning/style minimal so #didida_toast appears at its CSS-defined position
        dim.style.position = 'fixed';
        dim.style.left = '0';
        dim.style.top = '0';
        dim.style.right = '0';
        dim.style.bottom = '0';
        dim.style.background = '#00000060';
        dim.style.zIndex = '100002';
        dim.style.opacity = '0';
        dim.style.visibility = 'hidden';
        dim.style.pointerEvents = 'none';
        document.body.appendChild(dim);
        // Clicking on dimmed area closes toast and itself
        dim.addEventListener('click', () => {
            hideToast();
            hideDim();
        });
        return dim;
    }

    function showDim() {
        ensureDim();
        dim.classList.add('open');
        dim.style.visibility = 'visible';
        dim.style.opacity = '1';
        dim.style.pointerEvents = 'auto';
    }

    function hideDim() {
        if (!dim) return;
        dim.classList.remove('open');
        dim.style.opacity = '0';
        dim.style.visibility = 'hidden';
        dim.style.pointerEvents = 'none';
    }

    // Toggle toast and dimmed overlay on #type-info click
    if (btnTypeInfo) {
        btnTypeInfo.addEventListener('click', (e) => {
            if (e && typeof e.preventDefault === 'function') e.preventDefault();
            if (e && typeof e.stopPropagation === 'function') e.stopPropagation();
            if (!toast) return;
            const willOpen = !toast.classList.contains('show');
            if (willOpen) {
                toast.classList.add('show');
                showDim();
                // Inject content without wiping existing toast chrome
                let slot = toast.querySelector('#type_info_content');
                if (!slot) {
                    slot = document.createElement('div');
                    slot.id = 'type_info_content';
                    slot.className = 'type-info__content';
                    toast.appendChild(slot);
                }
                slot.innerHTML = TYPE_INFO_HTML;
                // Ensure toast is above the dim layer
                const z = parseInt(window.getComputedStyle(toast).zIndex || '0', 10);
                if (!z || z <= 100002) {
                    toast.style.zIndex = '100003';
                }
            } else {
                toast.classList.remove('show');
                hideDim();
            }
        });
    }

    // Close when clicking outside (and hide toast with improved logic)
    document.addEventListener('click', function (e) {
        const clickedInsideToast = toast && toast.contains ? toast.contains(e.target) : false;
        const clickedTypeInfoBtn = e.target.closest && e.target.closest('#type-info');
        if (!clickedInsideToast && !clickedTypeInfoBtn) {
            if (toast) toast.classList.remove('show');
            hideDim();
        }
    });
    // Optional: close on Escape (also hide toast)
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            if (toast) toast.classList.remove('show');
            hideDim();
        }
    });
})();

(() => {
    // 파일: scripts.js (검색 모듈 IIFE 상단 어딘가 전역에)
    let __searchOpeningTS = 0;

    try {
        console.debug('[search] module init');
    } catch (_) {
    }
    // 전역 폴백: 인라인 onclick에서 직접 호출 가능하도록
    window.__dididaOpenSearch = function (e) {
        try {
            console.debug('[search] inline onclick');
        } catch (_) {
        }
        if (e && typeof e.preventDefault === 'function') e.preventDefault();
        try {
            openSearch();
        } catch (err) {
            console.error('[search] openSearch failed from inline', err);
        }
        return false;
    };

    // --- 검색 모달을 필요 시 동적으로 생성 ---
    function ensureSearchModal() {
        let modal = document.getElementById('global_search');
        if (!modal) {
            modal = document.createElement('div');
            modal.id = 'global_search';
            modal.className = 'search-modal';
            modal.hidden = true;
            modal.innerHTML = `
                <div class="search-modal__backdrop" data-close="1"></div>
                <div class="search-modal__panel" role="dialog" aria-modal="true" aria-label="사이트 검색">
                    <input id="global_search_input" type="search" placeholder="검색어 입력…" autocomplete="off" />
                    <ul id="global_search_results"></ul>
                </div>
            `;
            document.body.appendChild(modal);
        }
        return modal;
    }

    let modal, input, list, initialized = false;

    function cacheRefs() {
        modal = document.getElementById('global_search') || ensureSearchModal();
        input = document.getElementById('global_search_input');
        list = document.getElementById('global_search_results');
    }

    // 기존 openSearch() 교체 (핵심 라인만 추가)
    function openSearch() {
        cacheRefs();
        if (!modal || !input || !list) return;

        __searchOpeningTS = (performance && performance.now) ? performance.now() : Date.now(); // ★ 가드 시작

        modal.hidden = false;
        modal.classList.add('open');
        input.value = '';
        list.innerHTML = '';
        input.focus();

        if (!initialized) {
            initHandlers();
            initialized = true;
        }

        // ★ 여유 시간 지나면 가드 해제 (동일 클릭으로 닫히는 것 방지)
        setTimeout(() => {
            __searchOpeningTS = 0;
        }, 180);
    }

    function closeSearch() {
        if (modal) modal.classList.remove('open');
        if (modal) modal.hidden = true;
    }

    // 한글 안전: 소문자화/분해 제거, NFC 정규화만
    const norm = (s) => (s || '').normalize('NFC').trim();

    // 전역 검색 포함 서브타입(필요 시 CPT 수정)
    const SEARCH_SUBTYPES = ['post', 'programs', 'facility'];

    // --- Local DOM assisted search (subjects & regions) for /programs/ and /facility/ ---
    function textNormK(s) {
        return (s || '').toString().trim();
    }

    function isProgramsPage() {
        return window.location.pathname === '/programs/';
    }

    function isFacilityPage() {
        return window.location.pathname === '/facility/';
    }

    function getFirstLinkAndTitleFromCard(card) {
        const a = card.querySelector('a[href]');
        const titleEl = card.querySelector('h3, .card__title, a');
        return {
            href: a ? a.getAttribute('href') : '#',
            label: textNormK(titleEl ? titleEl.textContent : '') || '(제목 없음)'
        };
    }

    function buildSubjectLabelToSlugMap() {
        // 대상: 모든 과목 li[data-subject], p 텍스트 → data-subject
        const map = new Map();
        document.querySelectorAll('.sub_sub_menu_course li[data-subject]')
            .forEach(li => {
                const slug = (li.getAttribute('data-subject') || '').trim();
                const p = li.querySelector('p');
                const label = textNormK(p ? p.textContent : li.textContent).replace(/\s*\d+\s*$/, '');
                if (slug && label) map.set(label, slug);
            });
        return map;
    }

    function buildRegionLabelToSlugMap() {
        // 대상: 지역 버튼 .region_sub_menu_btn 의 p 텍스트 → data-region
        const map = new Map();
        document.querySelectorAll('.region_sub_menu_btn').forEach(btn => {
            const slug = (btn.dataset.region || '').trim().toLowerCase();
            const p = btn.querySelector('p');
            const label = textNormK(p ? p.textContent : btn.textContent).replace(/\s*\d+\s*$/, '');
            if (slug && label) map.set(label, slug);
        });
        return map;
    }

    function getRegionSlugIfAny(q) {
        const query = textNormK(q);
        if (!query) return null;
        const regionMap = buildRegionLabelToSlugMap();
        // 1) 라벨(한글명) → 슬러그 매핑 시도
        if (regionMap.has(query)) return (regionMap.get(query) || '').toLowerCase();
        // 2) 버튼의 data-region 값 중 입력과 동일한 슬러그가 있는지(이미 슬러그를 직접 입력한 경우)
        const candidate = query.toLowerCase();
        let match = null;
        document.querySelectorAll('.region_sub_menu_btn').forEach(btn => {
            const slug = (btn.dataset.region || '').trim().toLowerCase();
            if (!match && slug && slug === candidate) match = slug;
        });
        return match;
    }

    // Fallback: when region buttons are not on the page, resolve region slug via WP REST terms
    async function resolveRegionSlugViaRest(labelOrSlug) {
        const q = (labelOrSlug || '').trim();
        if (!q) return null;
        // If user already typed a slug-like token, use it as-is
        if (/^[a-z0-9\-]+$/.test(q)) return q.toLowerCase();
        try {
            const params = new URLSearchParams();
            params.set('search', q);
            params.set('per_page', '1');
            params.set('_fields', 'slug');
            const r = await fetch(`/wp-json/wp/v2/region?${params.toString()}`, {credentials: 'same-origin'});
            if (!r.ok) return null;
            const arr = await r.json();
            if (Array.isArray(arr) && arr[0] && arr[0].slug) return String(arr[0].slug).toLowerCase();
            return null;
        } catch (e) {
            console.warn('[resolveRegionSlugViaRest] failed', e);
            return null;
        }
    }

    async function fetchRegionUnifiedHitsBySlug(slug) {
        if (!slug) return [];
        try {
            const res = await fetch(`/wp-json/loc/v1/search?region_slug=${encodeURIComponent(slug)}`, {credentials: 'same-origin'});
            if (!res.ok) return [];
            const json = await res.json();
            const arr = Array.isArray(json.hits) ? json.hits : [];
            return arr.map(h => ({href: h.href || '#', label: h.label || '(제목 없음)'}));
        } catch (e) {
            console.warn('[fetchRegionUnifiedHitsBySlug] failed', e);
            return [];
        }
    }

    function collectCardsBySubjectSlug(slug) {
        const hits = [];
        if (!slug) return hits;
        document.querySelectorAll('.card__item').forEach(card => {
            const s = (card.dataset.subject || '').trim().toLowerCase();
            if (s === slug.toLowerCase()) hits.push(getFirstLinkAndTitleFromCard(card));
        });
        return hits;
    }

    function collectCardsByRegionSlug(slug) {
        const hits = [];
        if (!slug) return hits;
        document.querySelectorAll('.card__item').forEach(card => {
            const regions = (card.dataset.region || '')
                .split(' ') // 공백 구분 다중 슬러그
                .map(x => x.trim().toLowerCase())
                .filter(Boolean);
            if (regions.includes(slug.toLowerCase())) hits.push(getFirstLinkAndTitleFromCard(card));
        });
        return hits;
    }

    function findLocalTaxonomyHits(q) {
        const localHits = [];
        const query = textNormK(q);
        if (!query) return localHits;

        // 1) 과목(예: "자율활동") → /programs/에서만 DOM 카드 검색
        if (isProgramsPage()) {
            const subjMap = buildSubjectLabelToSlugMap();
            const subjSlug = subjMap.get(query);
            if (subjSlug) {
                localHits.push(...collectCardsBySubjectSlug(subjSlug));
            }
        }

        // 2) 지역(예: "공주") → /programs/ 및 /facility/ 모두에서 DOM 카드 검색
        if (isProgramsPage() || isFacilityPage()) {
            const regionMap = buildRegionLabelToSlugMap();
            const regionSlug = regionMap.get(query);
            if (regionSlug) {
                localHits.push(...collectCardsByRegionSlug(regionSlug));
            }
        }
        return localHits;
    }

    // Canonicalize href for deduplication (absolute/relative merge)
    function normalizeHref(href) {
        const raw = (href == null) ? '' : String(href);
        if (!raw) return '';
        try {
            const u = new URL(raw, window.location.origin);
            // Normalize: use pathname + search (omit origin), trim trailing slash
            const path = (u.pathname || '/').replace(/\/+$/, '') || '/';
            const search = u.search || '';
            return path + search;
        } catch (_) {
            // Fallback: strip origin-like prefix and trailing slash
            return raw.replace(/^https?:\/\/[^/]+/i, '').replace(/\/+$/, '');
        }
    }

    function mergeDedupHits(pref, rest) {
        const seen = new Set();
        const add = (arr, into) => {
            (arr || []).forEach(h => {
                const key = normalizeHref(h && h.href);
                if (!key) return;
                if (seen.has(key)) return;
                seen.add(key);
                into.push(h);
            });
        };
        const out = [];
        add(pref, out);
        add(rest, out);
        return out;
    }

    function prefixLabelByHref(hit) {
        const href = (hit && hit.href ? hit.href : '').toLowerCase();
        if (!hit || !hit.label) return hit;
        if (href.includes('/programs/') || href.includes('/program/')) return {
            ...hit,
            label: `<span style="color: #0a7aff">#프로그램:</span> ${hit.label}`
        };
        if (href.includes('/facility/')) return {
            ...hit,
            label: `<span style="color: #0a7aff">#공간:</span> ${hit.label}`
        };
        return hit;
    }

    // === Deduplicate hits by href (front + server results merging guard) ===
    function dedupeByHref(items) {
        const seen = new Set();
        const out = [];
        for (const it of (items || [])) {
            const key = normalizeHref(it && it.href);
            if (!key) continue;
            if (seen.has(key)) continue;
            seen.add(key);
            out.push(it);
        }
        return out;
    }

    // ----- Label sanitizers to avoid duplicated titles like "#프로그램: 제목 제목" -----
    function collapseDupTitlePlain(text) {
        const t = String(text || '').replace(/\s+/g, ' ').trim();
        if (!t) return t;
        const m1 = t.match(/^(.+?)\s+\1$/);
        if (m1) return m1[1];
        return t;
    }

    function sanitizeLabelHTML(html) {
        const s = String(html || '').trim();
        if (!s) return s;

        // Pattern: <span>#프로그램:</span> TITLE ... (potential duplicated TITLE)
        const m = s.match(/^(<span[^>]*>#(?:프로그램|공간):<\/span>)\s*(.+)$/);
        if (m) {
            const prefixHTML = m[1];
            const rest = m[2];
            const tmp = document.createElement('div');
            tmp.innerHTML = rest;
            const plain = (tmp.textContent || '').replace(/\s+/g, ' ').trim();
            const collapsedPlain = collapseDupTitlePlain(plain);
            return `${prefixHTML} ${collapsedPlain}`;
        }

        const tmp = document.createElement('div');
        tmp.innerHTML = s;
        const plain = (tmp.textContent || '').replace(/\s+/g, ' ').trim();
        const collapsedPlain = collapseDupTitlePlain(plain);
        return collapsedPlain;
    }

    // 워드프레스 전역 검색(REST) + 강건한 폴백(더보기 링크 없이 빈 배열)
    async function fetchGlobalSearchResults(q, page = 1) {
        if (!q) return {hits: [], totalPages: 1};

        // 지역 쿼리인 경우: 백엔드 통합 엔드포인트 결과를 최우선으로 취합
        const regionSlug = getRegionSlugIfAny(q);
        let unifiedRegionHits = [];
        let slug = regionSlug;
        if (!slug && page === 1) {
            slug = await resolveRegionSlugViaRest(q);
        }
        if (slug && page === 1) {
            unifiedRegionHits = await fetchRegionUnifiedHitsBySlug(slug);
        }

        const BASE = '/wp-json/wp/v2/search';
        const p = new URLSearchParams();
        p.set('search', q);
        p.set('per_page', '20');
        p.set('page', String(page));
        p.set('type', 'post');

        if (Array.isArray(SEARCH_SUBTYPES) && SEARCH_SUBTYPES.length) {
            const csv = SEARCH_SUBTYPES.filter(Boolean).join(',');
            if (csv) p.set('subtype', csv);
        }
        p.set('_fields', 'id,title,url,link,type,subtype');

        const r = await fetch(`${BASE}?${p.toString()}`, {credentials: 'same-origin'});
        if (!r.ok) throw new Error(`HTTP ${r.status}`);
        const data = await r.json();
        const totalPages = Number(r.headers.get('X-WP-TotalPages')) || 1;

        // REST 결과 라벨링: subtype가 비어있거나 불일치해도 URL 패턴으로 보정
        const restHits = Array.isArray(data) ? data.map(item => {
            let label = (typeof item.title === 'string' && item.title.trim()) ? item.title : '(제목 없음)';
            const href = item.url || item.link || '#';
            const path = String(href).toLowerCase();
            const subtype = (item.subtype || '').toLowerCase();

            const isProgram = subtype === 'programs' || /\/programs?\//.test(path);
            const isFacility = subtype === 'facility' || /\/facility\//.test(path);

            if (isProgram) label = `<span style="color: #0a7aff">#프로그램:</span> ${label}`;
            else if (isFacility) label = `<span style="color: #0a7aff">#공간:</span> ${label}`;

            return {href, label};
        }) : [];

        const localHits = findLocalTaxonomyHits(q).map(prefixLabelByHref);

        // 병합 우선순위: 통합(지역) → 로컬(과목/지역 DOM) → 일반 REST
        const merged = mergeDedupHits(
            unifiedRegionHits.length ? unifiedRegionHits : [],
            mergeDedupHits(localHits, restHits)
        );
        return {hits: merged, totalPages};
    }

    // 검색 결과 상태 (키보드 내비게이션 + 페이지네이션)
    let currentHits = [];
    let activeIndex = -1;
    let paging = {q: '', page: 1, totalPages: 1}; // ← 추가

    function renderList(hits, state = 'done', q = '') {
        if (state === 'loading') {
            list.innerHTML = `<li class="search-result__item is-loading"><span>검색 중…</span></li>`;
            currentHits = [];
            activeIndex = -1;
            return;
        }
        if (!hits || hits.length === 0) {
            const emptyHint = q ? `“${q}”에 대한 결과가 없습니다` : '검색어를 입력하세요';
            list.innerHTML = `<li class="search-result__item is-empty"><span>${emptyHint}</span></li>`;
            currentHits = [];
            activeIndex = -1;
            return;
        }

        currentHits = hits;
        activeIndex = -1;
        list.innerHTML = currentHits.map((h, i) => {
            const safeLabel = sanitizeLabelHTML(h.label);
            return `
      <li class="search-result__item" data-idx="${i}">
          <a href="${h.href}" class="search-result__link">${safeLabel}</a>
      </li>`;
        }).join('')
            // 다음 페이지가 남아있으면 버튼 추가
            + (paging.page < paging.totalPages ? `
      <li class="search-result__more">
        <button type="button" id="search_load_more">더 결과 불러오기</button>
      </li>` : '');
    }

    function setActive(idx) {
        const items = list.querySelectorAll('.search-result__item');
        items.forEach(el => el.classList.remove('is-active'));
        if (items.length === 0) {
            activeIndex = -1;
            return;
        }
        if (idx < 0) idx = items.length - 1;
        if (idx >= items.length) idx = 0;
        activeIndex = idx;
        const el = items[activeIndex];
        if (el) {
            el.classList.add('is-active');
            const elTop = el.offsetTop;
            const elBottom = elTop + el.offsetHeight;
            if (elTop < list.scrollTop) list.scrollTop = elTop;
            else if (elBottom > list.scrollTop + list.clientHeight) list.scrollTop = elBottom - list.clientHeight;
        }
    }

    function activateCurrent() {
        const el = list.querySelector('.search-result__item.is-active a') || list.querySelector('.search-result__item a');
        if (el) el.click();
    }

    function initHandlers() {
        if (!input || !list) return;

        let timer;
        let lastIssuedQ = '';

        input.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(async () => {
                const q = norm(input.value);
                lastIssuedQ = q;
                if (!q) {
                    paging = {q: '', page: 1, totalPages: 1};
                    renderList([], 'done', '');
                    return;
                }
                renderList([], 'loading');
                try {
                    const {hits, totalPages} = await fetchGlobalSearchResults(q, 1);
                    if (lastIssuedQ !== q) return; // race guard
                    paging = {q, page: 1, totalPages};
                    renderList(dedupeByHref(hits), 'done', q);
                } catch (e) {
                    console.error(e);
                    paging = {q, page: 1, totalPages: 1};
                    renderList([], 'done', q);
                }
            }, 180);
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                setActive(activeIndex + 1);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                setActive(activeIndex - 1);
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if (activeIndex >= 0 && currentHits[activeIndex]) {
                    window.location.href = currentHits[activeIndex].href;
                } else if (currentHits[0]) {
                    window.location.href = currentHits[0].href;
                }
                // 결과가 없으면 아무 것도 하지 않음
            } else if (e.key === 'Escape') {
                closeSearch();
            }
        });

        list.addEventListener('click', async (e) => {
            const btn = e.target.closest && e.target.closest('#search_load_more');
            if (!btn) return;
            // 다음 페이지 로드
            const nextPage = paging.page + 1;
            btn.disabled = true;
            try {
                const {hits} = await fetchGlobalSearchResults(paging.q, nextPage);
                // 기존 결과 유지 + 추가 (중복 제거)
                const merged = dedupeByHref(currentHits.concat(hits));
                paging.page = nextPage;
                renderList(merged, 'done', paging.q);
            } catch (err) {
                console.error(err);
                btn.disabled = false; // 실패 시 다시 시도 가능
            }
        });

        // 기존 문서 클릭 닫기 핸들러 내부 조건 교체
        document.addEventListener('click', (e) => {
            if (!modal || modal.hidden) return;

            // ★ 방금 연 직후엔 무시 (열자마자 닫히는 현상 방지)
            const now = (performance && performance.now) ? performance.now() : Date.now();
            if (__searchOpeningTS && (now - __searchOpeningTS) < 160) return;

            const panel = modal.querySelector('.search-modal__panel');
            const isBackdrop = e.target && e.target.hasAttribute && e.target.hasAttribute('data-close');
            const clickedOutside = panel && !panel.contains(e.target);
            const clickedSearchBtn = e.target && (e.target.id === 'search' || !!(e.target.closest && e.target.closest('#search')));
            if (clickedSearchBtn) return;

            if (isBackdrop || clickedOutside) closeSearch();
        }, {passive: true});
    }

    // 버튼 바인딩(로드 시점 안전화)
    function bindSearchButton() {
        const btn = document.getElementById('search');
        if (!btn) return;

        function onSearchClick(e) {
            try {
                console.debug('[search] #search clicked');
            } catch (_) {
            }
            if (e) {
                if (typeof e.preventDefault === 'function') e.preventDefault();
                if (typeof e.stopPropagation === 'function') e.stopPropagation();
                if (typeof e.stopImmediatePropagation === 'function') e.stopImmediatePropagation();
            }
            // 다음 틱에서 열어 동일 클릭에서의 '즉시 닫힘'을 회피
            setTimeout(() => {
                openSearch();
            }, 0);
        }

        // 인라인/프로퍼티 핸들러도 설정 (상위에서 addEventListener를 막아도 동작)
        btn.onclick = onSearchClick;
        // 마우스다운 단계에서 캡처 (click 이전에 보장)
        btn.addEventListener('mousedown', (e) => {
            if (e && typeof e.preventDefault === 'function') e.preventDefault();
            if (e && typeof e.stopPropagation === 'function') e.stopPropagation();
            if (e && typeof e.stopImmediatePropagation === 'function') e.stopImmediatePropagation();
            setTimeout(() => {
                openSearch();
            }, 0);
        }, {capture: true, passive: false});
        // 1) 캡처 단계에서 먼저 가로채기 (다른 버블링 핸들러보다 우선)
        btn.addEventListener('click', onSearchClick, {capture: true, passive: false});
        // 2) 버블 단계에서도 한 번 더 바인딩 (일반 케이스)
        btn.addEventListener('click', onSearchClick, {passive: false});
        // 3) 키보드 접근성 (엔터/스페이스)
        btn.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                onSearchClick(e);
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bindSearchButton);
    } else {
        bindSearchButton();
    }

    // Fallback: delegation (동적 재렌더링 대비)
    document.addEventListener('click', (ev) => {
        const t = ev.target && (ev.target.closest ? ev.target.closest('#search') : null);
        if (!t) return;
        if (ev && typeof ev.preventDefault === 'function') ev.preventDefault();
        if (typeof ev.stopPropagation === 'function') ev.stopPropagation();
        if (typeof ev.stopImmediatePropagation === 'function') ev.stopImmediatePropagation();
        setTimeout(() => {
            openSearch();
        }, 0);
    }, {passive: false});
    // 캡처 단계에서도 한 번 더 보장 (상위에서 stopPropagation 해도 동작)
    document.addEventListener('click', (ev) => {
        const t = ev.target && (ev.target.closest ? ev.target.closest('#search') : null);
        if (!t) return;
        try {
            console.debug('[search] capture delegation');
        } catch (_) {
        }
        if (ev && typeof ev.preventDefault === 'function') ev.preventDefault();
        if (typeof ev.stopPropagation === 'function') ev.stopPropagation();
        if (typeof ev.stopImmediatePropagation === 'function') ev.stopImmediatePropagation();
        setTimeout(() => {
            openSearch();
        }, 0);
    }, {capture: true, passive: false});
    // mousedown 캡처 위임 (어떤 click 방지 로직보다 먼저 개입)
    document.addEventListener('mousedown', (ev) => {
        const t = ev.target && (ev.target.closest ? ev.target.closest('#search') : null);
        if (!t) return;
        try {
            console.debug('[search] capture mousedown delegation');
        } catch (_) {
        }
        if (ev && typeof ev.preventDefault === 'function') ev.preventDefault();
        if (typeof ev.stopPropagation === 'function') ev.stopPropagation();
        if (typeof ev.stopImmediatePropagation === 'function') ev.stopImmediatePropagation();
        setTimeout(() => {
            openSearch();
        }, 0);
    }, {capture: true, passive: false});
})();