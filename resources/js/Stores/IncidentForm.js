import { defineStore } from "pinia";
import { ref } from "vue";

export const useIncidentForm = defineStore('incidentForm', () => {
    const form = ref({
        basic: '',
        sheet: []
    });

    function setQuestions(questions) {
        const oldSheet = form.value.sheet;

        form.value.sheet = questions.map(q => {
            const existing = oldSheet.find(
                item => Number(item.id) === Number(q.id)
            );

            return existing ?? {
                id: q.id,
                type: q.type,
                required: Boolean(Number(q.required_answer)),
                answer: q.type === 'Upload' ? null : ''
            };
        });
    }

    function getAnswer(id) {
        return form.value.sheet.find(
            item => item.id === id
        );
    }

    function reset() {
        form.value.sheet = [];
    }

    return {
        form,
        setQuestions,
        getAnswer,
        reset
    };
});