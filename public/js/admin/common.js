function commonManager(inputFormData) {
    return {

        isModalOpen: false,
        isDeleteModalOpen: false,
        modalMode: 'create', // create | edit
        router: "",
        formData: inputFormData,

        // Action URL động
        get formAction() {
            return this.router !== "" ? this.router : false;
        },

        // --- Logic Modal Create/Edit ---
        openModal(mode, router, data = null) {
            this.modalMode = mode;
            this.router = router;
            if (mode === 'edit' && data) {
                this.formData = JSON.parse(JSON.stringify(data));
            } else {
                this.resetForm(); // Reset về rỗng
            }
            this.isModalOpen = true;
        },

        closeModal() {
            this.isModalOpen = false;
            $(".message-error").remove();
        },

        resetForm() {
            this.formData = inputFormData;
        },

    }
}