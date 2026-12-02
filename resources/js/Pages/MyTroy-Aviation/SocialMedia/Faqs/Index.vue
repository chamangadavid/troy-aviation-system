<!-- resources\js\Pages\MyTroy-Aviation\SocialMedia\Faqs\Index.vue -->
<script setup>
import MyTroyAviationLayout from '@/Layouts/MyTroyAviationLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3'
import { computed, ref } from 'vue'


/*
|--------------------------------------------------------------------------
| PROPS
|--------------------------------------------------------------------------
*/

const props = defineProps({

    about: {
        type: Object,
        default: () => ({

        }),
    },


})


</script>


<template>

    <Head title="Faqs" />


    <MyTroyAviationLayout>

        <div class="troy-page">


            <!-- =====================================================
                 HEADER
            ====================================================== -->

            <div class="page-header">

                <div>

                    <h1>
                        Frequent Asked Questions
                    </h1>

                    <p>
                        Manage all Frequent Asked Questions information
                    </p>

                </div>

            </div>




            <!-- =====================================================
                 TABLE CARD
            ====================================================== -->

        </div>

    </MyTroyAviationLayout>

</template>


<style scoped>

/*
|--------------------------------------------------------------------------
| PAGE
|--------------------------------------------------------------------------
*/

.troy-page {

    padding: 10px;

    width: 100%;

}


/*
|--------------------------------------------------------------------------
| HEADER
|--------------------------------------------------------------------------
*/

.page-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    margin-bottom: 25px;

}

.page-header h1 {

    margin: 0;

    font-size: 28px;

    font-weight: 700;

    color: #111827;

}

.page-header p {

    margin: 6px 0 0;

    color: #6b7280;

    font-size: 14px;

}



</style>