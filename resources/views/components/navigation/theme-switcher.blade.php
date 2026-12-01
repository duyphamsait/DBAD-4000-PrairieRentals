<div class="theme-switcher" role="group" aria-label="Color theme" x-data>
    <template x-for="theme in [{id:'light',label:'Light'},{id:'dark',label:'Dark'},{id:'system',label:'System'}]" :key="theme.id">
        <button type="button" class="theme-switcher__option" :aria-pressed="$store.theme.choice === theme.id" @click="$store.theme.set(theme.id)" x-text="theme.label"></button>
    </template>
</div>
