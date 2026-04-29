// MVC DATA ADAPTER: Mapping Server-Side PHP data to AMCharts
const admissionsAll = window.analyticsData.map(d => ({ month: d.month, value: d.admissions }));
const feesAll = window.analyticsData.map(d => ({ month: d.month, value: d.fees }));
const departments = window.deptData.map(d => ({ dept: d.dept, value: d.students }));
const attendance = window.deptData.map(d => ({ dept: d.dept, value: d.attendance }));
const placement = window.deptData.map(d => ({ dept: d.dept, value: d.placement }));

am5.ready(function() {

    let rootMap = {};
    let seriesMap = {}; 

    function updateDashboard(category) {
        let admData, feeData;

        if (category === 'all') {
            // Update KPIs
            document.getElementById("totalStudents").innerText = window.kpiSummary.totalStudents;
            document.getElementById("totalFees").innerText = "₹" + window.kpiSummary.totalFees;
            document.getElementById("avgAttendance").innerText = window.kpiSummary.avgAttendance;
            document.getElementById("placementRate").innerText = window.kpiSummary.placementRate;

            admData = admissionsAll;
            feeData = feesAll;

            // Reset DataGrid
            $('#performanceGrid').DataTable().search('').draw();
        } else {
            const d = window.deptData.find(x => x.dept === category);
            const trend = window.deptTrends[category] || [];

            if (d) {
                document.getElementById("totalStudents").innerText = d.students;
                document.getElementById("totalFees").innerText = "₹" + d.fees;
                document.getElementById("avgAttendance").innerText = d.attendance + "%";
                document.getElementById("placementRate").innerText = d.placement + "%";
            }

            admData = trend.map(t => ({ month: t.month, value: t.admissions }));
            feeData = trend.map(t => ({ month: t.month, value: t.fees }));

            // Filter DataGrid to show only this dept
            $('#performanceGrid').DataTable().search(category).draw();
        }

        // Update Charts
        if (seriesMap.admission) seriesMap.admission.data.setAll(admData);
        if (seriesMap.fee) seriesMap.fee.data.setAll(feeData);
    }

    // --- CHART INITIALIZATION ---

    function createAdmissionChart() {
        const root = am5.Root.new("admissionChart");
        root._logo.dispose();
        root.setThemes([am5themes_Animated.new(root)]);

        const chart = root.container.children.push(am5xy.XYChart.new(root, {
            paddingTop: 15, paddingBottom: 0, paddingLeft: 40, paddingRight: 20
        }));
        const xAxis = chart.xAxes.push(am5xy.CategoryAxis.new(root, {
            categoryField: "month",
            renderer: am5xy.AxisRendererX.new(root, { minGridDistance: 30, grid: { template: { visible: false } } })
        }));
        const yAxis = chart.yAxes.push(am5xy.ValueAxis.new(root, {
            renderer: am5xy.AxisRendererY.new(root, { strokeOpacity: 0, grid: { template: { strokeDasharray: [3, 3] } } })
        }));

        chart.set("cursor", am5xy.XYCursor.new(root, { behavior: "zoomX", xAxis: xAxis }));

        seriesMap.admission = chart.series.push(am5xy.LineSeries.new(root, {
            xAxis: xAxis, yAxis: yAxis, valueYField: "value", categoryXField: "month",
            tooltip: am5.Tooltip.new(root, { labelText: "{categoryX}: [bold]{valueY}[/]", getFillFromSprite: false })
        }));

        seriesMap.admission.set("stroke", am5.color(0x00d2ff)); // Glowing Cyan
        
        seriesMap.admission.strokes.template.setAll({ 
            strokeWidth: 5, shadowColor: am5.color(0x00d2ff), shadowBlur: 15, shadowOffsetX: 0, shadowOffsetY: 0
        });
        seriesMap.admission.fills.template.setAll({
            fillOpacity: 0.3, visible: true,
            fill: am5.LinearGradient.new(root, { stops: [{ color: am5.color(0x4318ff) }, { color: am5.color(0xffffff), opacity: 0 }] })
        });
        seriesMap.admission.bullets.push(() => am5.Bullet.new(root, { sprite: am5.Circle.new(root, { radius: 6, fill: am5.color(0x4318ff), stroke: am5.color(0xffffff), strokeWidth: 2 }) }));

        xAxis.data.setAll(admissionsAll);
        seriesMap.admission.data.setAll(admissionsAll);
        seriesMap.admission.appear(1500, 100);
        chart.appear(1000, 100);
    }

    function createFeeChart() {
        const root = am5.Root.new("feeChart");
        root._logo.dispose();
        root.setThemes([am5themes_Animated.new(root)]);
        const chart = root.container.children.push(am5xy.XYChart.new(root, {
            paddingTop: 15, paddingBottom: 0, paddingLeft: 40, paddingRight: 20
        }));
        const xAxis = chart.xAxes.push(am5xy.CategoryAxis.new(root, { categoryField: "month", renderer: am5xy.AxisRendererX.new(root, { minGridDistance: 30, grid: { visible: false } }) }));
        const yAxis = chart.yAxes.push(am5xy.ValueAxis.new(root, { renderer: am5xy.AxisRendererY.new(root, {}) }));
        chart.set("cursor", am5xy.XYCursor.new(root, {}));

        seriesMap.fee = chart.series.push(am5xy.ColumnSeries.new(root, { 
            xAxis: xAxis, yAxis: yAxis, valueYField: "value", categoryXField: "month",
            tooltip: am5.Tooltip.new(root, { labelText: "{categoryX}: [bold]{valueY}L[/]" })
        }));

        seriesMap.fee.columns.template.setAll({ 
            cornerRadiusTL: 8, cornerRadiusTR: 8, strokeOpacity: 0, shadowColor: am5.color(0x000000), shadowBlur: 20, shadowOpacity: 0.2
        });

        seriesMap.fee.columns.template.adapters.add("fill", (fill, target) => {
            return chart.get("colors").getIndex(seriesMap.fee.columns.indexOf(target));
        });

        xAxis.data.setAll(feesAll);
        seriesMap.fee.data.setAll(feesAll);
        seriesMap.fee.appear(1500, 100);
        chart.appear(1000, 100);
    }

    function createDeptChart() {
        const root = am5.Root.new("deptChart");
        root._logo.dispose(); root.setThemes([am5themes_Animated.new(root)]);
        const chart = root.container.children.push(am5percent.PieChart.new(root, { layout: root.verticalLayout, paddingTop: 0, paddingBottom: 0, paddingLeft: 0, paddingRight: 0 }));
        const series = chart.series.push(am5percent.PieSeries.new(root, { 
            valueField: "value", categoryField: "dept", radius: am5.percent(100),
            tooltip: am5.Tooltip.new(root, { labelText: "{category}: [bold]{value}[/] ([bold]{valuePercentTotal.formatNumber('0.00')}%[/])" })
        }));
        series.slices.template.setAll({ strokeWidth: 2, stroke: am5.color(0xffffff), shadowColor: am5.color(0x000000), shadowBlur: 15, shadowOpacity: 0.15 });
        series.data.setAll(departments);
        series.labels.template.set("forceHidden", true); series.ticks.template.set("forceHidden", true);
        const l = chart.children.push(am5.Legend.new(root, { centerX: am5.p50, x: am5.p50, marginTop: 15 }));
        l.data.setAll(series.dataItems);
        series.appear(1500, 100); chart.appear(1000, 100);
    }

    function createAttendanceChart() {
        const root = am5.Root.new("attendanceChart");
        root._logo.dispose(); root.setThemes([am5themes_Animated.new(root)]);
        const chart = root.container.children.push(am5xy.XYChart.new(root, {}));
        const xAxis = chart.xAxes.push(am5xy.CategoryAxis.new(root, { categoryField: "dept", renderer: am5xy.AxisRendererX.new(root, {}) }));
        const yAxis = chart.yAxes.push(am5xy.ValueAxis.new(root, { min:0, max:100, renderer: am5xy.AxisRendererY.new(root, {}) }));
        const series = chart.series.push(am5xy.ColumnSeries.new(root, { xAxis: xAxis, yAxis: yAxis, valueYField: "value", categoryXField: "dept", tooltip: am5.Tooltip.new(root, { labelText: "{categoryX}: [bold]{valueY}%[/]" }) }));
        series.columns.template.setAll({ cornerRadiusTL:12, cornerRadiusTR:12, shadowColor: am5.color(0x985eff), shadowBlur: 12, shadowOpacity: 0.4 });
        series.columns.template.adapters.add("fill", (fill, target) => { return chart.get("colors").getIndex(series.columns.indexOf(target) + 2); });
        xAxis.data.setAll(attendance); series.data.setAll(attendance);
        series.appear(1500, 100); chart.appear(1000, 100);
    }

    function createPlacementChart() {
        const root = am5.Root.new("placementChart");
        root._logo.dispose(); root.setThemes([am5themes_Animated.new(root)]);
        const chart = root.container.children.push(am5radar.RadarChart.new(root, {}));
        const xAxis = chart.xAxes.push(am5xy.CategoryAxis.new(root, { categoryField: "dept", renderer: am5radar.AxisRendererCircular.new(root, {}) }));
        const yAxis = chart.yAxes.push(am5xy.ValueAxis.new(root, { renderer: am5radar.AxisRendererRadial.new(root, {}) }));
        const series = chart.series.push(am5radar.RadarColumnSeries.new(root, { xAxis: xAxis, yAxis: yAxis, valueYField: "value", categoryXField: "dept", tooltip: am5.Tooltip.new(root, { labelText: "{categoryX}: [bold]{valueY}%[/]" }) }));
        series.columns.template.setAll({ cornerRadius: 15, shadowColor: am5.color(0x00aaff), shadowBlur: 15, shadowOpacity: 0.4 });
        series.columns.template.adapters.add("fill", (fill, target) => { return chart.get("colors").getIndex(series.columns.indexOf(target) + 1); });
        xAxis.data.setAll(placement); series.data.setAll(placement);
        series.appear(1500, 100); chart.appear(1000, 100);
    }

    createAdmissionChart(); createFeeChart(); createDeptChart(); createAttendanceChart(); createPlacementChart();

    // FILTER LOGIC
    document.getElementById("viewFilter").addEventListener("change", (e) => {
        updateDashboard(e.target.value);
    });

    // --- DATATABLE INITIALIZATION ---
    $('#performanceGrid').DataTable({
        pageLength: 5, lengthMenu: [5, 10, 20], order: [[1, "desc"]], responsive: true,
        dom: '<"data-table-top"fl>rt<"data-table-bottom"ip>', 
        language: { search: "_INPUT_", searchPlaceholder: "Search Intelligence Ledger...", lengthMenu: "Show _MENU_ entries" }
    });

    $('#monthlyGrid').DataTable({
        pageLength: 5, lengthMenu: [5, 10, 50], order: [[0, "asc"]], responsive: true,
        dom: '<"data-table-top"fl>rt<"data-table-bottom"ip>', 
        language: { search: "_INPUT_", searchPlaceholder: "Explore Monthly Trends...", lengthMenu: "Show _MENU_ entries" }
    });

    // --- GLOBAL SEARCH INTEGRATION ---
    $('.search-input').on('keyup input', function() {
        const val = $(this).val();
        $('#performanceGrid').DataTable().search(val).draw();
        $('#monthlyGrid').DataTable().search(val).draw();
    });

});
