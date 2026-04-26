function confirmModal() {
    return {
        isConfirmOpen: false,
        confirmConfig: {
            action: "", // URL submit form
            method: "DELETE", // POST, DELETE, PUT...
            type: "danger", // danger | success | warning | info
            title: "",
            message: "",
            body: {},
            buttonText: "Đồng ý",
            icon: "",
            colorClass: "",
            btnClass: "",
        },

        /**
         * Hàm gọi Modal Xác nhận chung
         * @param {Object} options - { action, method, type, title, message, buttonText }
         */
        openConfirm(options) {
            // 1. Gán dữ liệu cơ bản
            this.confirmConfig.action = options.action;
            this.confirmConfig.method = options.method || "DELETE";
            this.confirmConfig.type = options.type || "danger";
            this.confirmConfig.title = options.title || "Xác nhận hành động?";
            this.confirmConfig.message =
                options.message || "Bạn có chắc chắn muốn thực hiện?";
            this.confirmConfig.buttonText = options.buttonText || "Xác nhận";
            this.confirmConfig.body = options.body || {};

            // 2. Map giao diện theo Type (Màu sắc & Icon)
            const styles = {
                danger: {
                    icon: "fa-triangle-exclamation",
                    color: "red",
                    btn: "bg-red-600 hover:bg-red-700 shadow-red-200",
                },
                success: {
                    icon: "fa-rotate-left", // Hoặc fa-check
                    color: "green",
                    btn: "bg-green-600 hover:bg-green-700 shadow-green-200",
                },
                warning: {
                    icon: "fa-user-xmark", // Hoặc fa-bell
                    color: "orange",
                    btn: "bg-orange-500 hover:bg-orange-600 shadow-orange-200",
                },
                info: {
                    icon: "fa-circle-info",
                    color: "blue",
                    btn: "bg-blue-600 hover:bg-blue-700 shadow-blue-200",
                },
            };

            const style = styles[this.confirmConfig.type] || styles.danger;

            // 3. Set style dynamic
            this.confirmConfig.icon = style.icon;
            this.confirmConfig.colorClass = `bg-${style.color}-50 text-${style.color}-500 border-${style.color}-100`;
            this.confirmConfig.btnClass = style.btn;

            // 4. Mở modal
            this.isConfirmOpen = true;
        },

        closeConfirm() {
            this.isConfirmOpen = false;
        },
    };
}
