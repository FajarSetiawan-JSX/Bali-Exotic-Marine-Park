import { defineStore } from "pinia";
import { ref } from "vue";

export const usePatrolForm = defineStore('patrolForm', () => {
    const form = ref({
        basic: '',
        area: '',
        sheet: []
    });

    function setQuestions(questions) {
        const oldSheet = form.value.sheet;

        const flattenQuestions = questions.flatMap(q => [
            q,
            ...(q.child ? [q.child] : [])
        ]);

        form.value.sheet = flattenQuestions.map(q => {
            const existing = oldSheet.find(
                item => item.question_id == q.id
            );
            return existing ?? {
                question_id: q.id,
                type: q.type,
                required: Boolean(q.required_answer),
                answer: q.type === 'Upload' ? null : ''
            };
        });
    }

    function getAnswer(id) {
        return form.value.sheet.find(
            item => item.question_id === id
        );
    }

    function reset() {
        form.value.area = '';
        form.value.sheet = [];
    }

    return {
        form,
        setQuestions,
        getAnswer,
        reset
    };
});