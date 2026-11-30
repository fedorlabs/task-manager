import { defineStore } from "pinia";
import { columnsService } from "@/services";
import { withLoading } from "@/common/store-helpers";

export const DEFAULT_COLUMN_TITLE = "New column";

export const useColumnsStore = defineStore("columns", {
  state: () => ({
    columns: [],
    loading: false,
    error: null,
  }),

  getters: {},

  actions: {
    async fetchColumns() {
      return withLoading(this, async () => {
        this.columns = await columnsService.fetchColumns();
      });
    },

    async addColumn() {
      return withLoading(this, async () => {
        const newColumn = await columnsService.createColumn({
          title: DEFAULT_COLUMN_TITLE,
        });
        this.columns = [...this.columns, newColumn];
        return newColumn;
      });
    },

    async updateColumn(column) {
      return withLoading(this, async () => {
        await columnsService.updateColumns(column);
        const index = this.columns.findIndex(({ id }) => id === column.id);
        if (index !== -1) {
          this.columns = [
            ...this.columns.slice(0, index),
            column,
            ...this.columns.slice(index + 1),
          ];
        }
      });
    },

    async deleteColumn(id) {
      return withLoading(this, async () => {
        await columnsService.deleteColumns(id);
        this.columns = this.columns.filter((column) => column.id !== id);
      });
    },
  },
});
