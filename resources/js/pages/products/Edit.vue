<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import Button from '@/components/ui/button/Button.vue';
import Label from '@/components/ui/label/Label.vue';
import Input from '@/components/ui/input/Input.vue';

// Breadcrumbs

const props = defineProps<{
    product: {
        id: number;
        name: string;
        price: number;
        description: string;
    };
}>();

// Form initialization
const form = useForm({
    name: props.product.name,
    price: props.product.price,
    description: props.product.description,
});

// Submit handler
const handleSubmit = () => {
    form.put(`/products/${props.product.id}`, {
        onSuccess: () => {
            // Optionally, you can add a success message or redirect after successful update
        },
    });
};
</script>

<template>

    <Head title="Edit Products" />

    <AppLayout :breadcrumbs="[
        {
            title: 'Edit a Product',
            href: `/products/${props.product.id}/edit`,
        },
    ]">
        <div class="p-4">
            <form @submit.prevent="handleSubmit" class="w-8/12 space-y-4">

                <!-- Name -->
                <div class="space-y-2">
                    <Label for="name">Name</Label>
                    <Input id="name" v-model="form.name" type="text" placeholder="Product name" />
                    <div class="text-red-500 text-sm" v-if="form.errors.name">
                        {{ Array.isArray(form.errors.name) ? form.errors.name.join(', ') : form.errors.name }}
                    </div>
                </div>

                <!-- Price -->
                <div class="space-y-2">
                    <Label for="price">Price</Label>
                    <Input id="price" v-model="form.price" type="number" placeholder="Product price" />
                    <div class="text-red-500 text-sm" v-if="form.errors.price">
                        {{ Array.isArray(form.errors.price) ? form.errors.price.join(', ') : form.errors.price }}
                    </div>
                </div>

                <!-- Description -->
                <div class="space-y-2">
                    <Label for="description">Description</Label>
                    <Input id="description" v-model="form.description" type="text" placeholder="Product description" />
                    <div class="text-red-500 text-sm" v-if="form.errors.description">
                        {{ Array.isArray(form.errors.description) ? form.errors.description.join(', ') :
                            form.errors.description }}
                    </div>
                </div>



                <Button type="submit" :disabled="form.processing">Edit a Product</Button>
            </form>
        </div>
    </AppLayout>
</template>