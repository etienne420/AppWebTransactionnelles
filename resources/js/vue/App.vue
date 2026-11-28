<template>
    <nav>
        <RouterLink :to="{ name: 'articles' }">Articles</RouterLink>
    </nav>

    <main>
        <RouterView />
    </main>
</template>
